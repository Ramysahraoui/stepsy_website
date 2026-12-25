<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;
use App\Models\ActivityLog;
use App\Models\Setting;
use App\Models\User;

/** The owner's page for the people who work in the shop. The owner's own account is never editable from here. */
final class StaffController extends Controller
{
    protected string $layout = 'admin';

    public function __construct()
    {
        if (!User::staffInstalled()) {
            Session::flash('error', t('Staff accounts need one database update first: import database/upgrade-staff.sql in phpMyAdmin.'));
            self::redirect('/admin');
        }
    }

    public function index(): void
    {
        $this->view('admin/staff/index', ['title' => t('Staff'), 'team' => User::team()]);
    }

    public function create(): void
    {
        $this->view('admin/staff/form', ['title' => t('Add someone'), 'row' => null]);
    }

    public function edit(int $id): void
    {
        $row = $this->findOr404(User::findStaff($id));
        $this->view('admin/staff/form', ['title' => $row['name'], 'row' => $row]);
    }

    public function store(): void
    {
        $data = $this->validated(null);
        $password = User::randomPassword();
        User::create($data + ['role' => 'staff', 'password_hash' => password_hash($password, PASSWORD_DEFAULT), 'must_change_password' => 1]);
        $this->showPassword($data['name'], $data['email'], $password);
    }

    public function update(int $id): void
    {
        $row = $this->findOr404(User::findStaff($id));
        User::update($id, $this->validated($row));
        Session::flash('success', t('Changes saved. They apply at once.'));
        self::redirect('/admin/staff');
    }

    public function resetPassword(int $id): void
    {
        $row = $this->findOr404(User::findStaff($id));
        $this->confirm("/admin/staff/$id");
        $this->showPassword($row['name'], $row['email'], User::temporaryPassword($id));
    }

    /** For someone who lost both the phone and the recovery codes. */
    public function resetCode(int $id): void
    {
        $row = $this->findOr404(User::findStaff($id));
        $this->confirm("/admin/staff/$id");
        if (User::hasCode($row)) {
            User::removeCode($id);
        }
        Session::flash('success', t(':name signs in without a code until they turn it on again.', ['name' => $row['name']]));
        self::redirect("/admin/staff/$id");
    }

    /** Does everyone need a code? */
    public function codeRule(): void
    {
        if (!User::codeInstalled()) {
            self::redirect('/admin/staff');
        }
        $this->confirm('/admin/staff');
        Setting::set('require_code', isset($_POST['require_code']) ? '1' : '');
        Session::flash('success', t('Changes saved. They apply at once.'));
        self::redirect('/admin/staff');
    }

    public function destroy(int $id): void
    {
        $row = $this->findOr404(User::findStaff($id));
        $this->confirm("/admin/staff/$id");
        User::delete($id);
        Session::flash('success', t(':name can no longer sign in.', ['name' => $row['name']]));
        self::redirect('/admin/staff');
    }

    public function log(): void
    {
        $user = max(0, (int) $this->query('user'));
        $this->view('admin/staff/log', ['title' => t('Activity log'), 'user' => $user, 'team' => User::team(), 'results' => ActivityLog::list($user, $this->page())]);
    }

    private function confirm(string $back): void
    {
        $v = new Validator($_POST);
        Auth::confirmPassword($v);
        if (!$v->passes()) {
            $this->backWithErrors($back, $v);
        }
    }

    private function showPassword(string $name, string $email, string $password): never
    {
        Session::flash('staff_password', ['name' => $name, 'email' => $email, 'password' => $password]);
        self::redirect('/admin/staff');
    }

    /** @return array<string,mixed> */
    private function validated(?array $row): array
    {
        $v = new Validator($_POST);
        $sent = is_array($_POST['areas'] ?? null) ? $_POST['areas'] : [];
        $data = [
            'name' => $v->text('name', t('a name'), 100),
            'email' => $v->email('email', true),
            'areas' => implode(',', array_filter(array_keys(User::AREAS), static fn ($area) => in_array($area, $sent, true))),
            'is_active' => $row ? (int) isset($_POST['is_active']) : 1,
        ];
        if ($data['areas'] === '') {
            $v->fail('areas', t('Choose at least one part of the dashboard.'));
        }
        $other = $data['email'] === '' ? null : User::findByEmail($data['email']);
        if ($other && (int) $other['id'] !== (int) ($row['id'] ?? 0)) {
            $v->fail('email', t('Another account uses this email.'));
        }
        Auth::confirmPassword($v);
        if (!$v->passes()) {
            $this->backWithErrors('/admin/staff/' . ($row['id'] ?? 'new'), $v);
        }
        return $data;
    }
}
