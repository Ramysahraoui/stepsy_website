<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Customer;

final class CustomerController extends Controller
{
    protected string $layout = 'admin';

    public function index(): void
    {
        $q = mb_substr($this->query('q'), 0, 80);
        $this->view('admin/customers/index', ['title' => t('Customers'), 'q' => $q, 'results' => Customer::adminList($q, $this->page())]);
    }

    /** Forgotten password: the owner checks who is calling, then reads out a temporary one. */
    public function resetPassword(int $id): void
    {
        $customer = $this->findOr404(Customer::find($id));
        $password = implode('-', str_split((string) random_int(10_000_000, 99_999_999), 4));
        Customer::update($id, ['password_hash' => password_hash($password, PASSWORD_DEFAULT), 'must_change_password' => 1]);
        Session::flash('success', t('Temporary password for :name: :password. It is shown only now. She will choose her own when she signs in.', ['name' => $customer['name'], 'password' => $password]));
        self::redirect('/admin/customers');
    }

    public function destroy(int $id): void
    {
        $this->findOr404(Customer::find($id));
        Customer::delete($id);
        Session::flash('success', t('Account deleted. Its orders are kept.'));
        self::redirect('/admin/customers');
    }
}
