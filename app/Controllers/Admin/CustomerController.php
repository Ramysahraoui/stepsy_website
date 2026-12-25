<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Customer;
use App\Models\CustomerNote;
use App\Models\Order;

final class CustomerController extends Controller
{
    protected string $layout = 'admin';

    public function index(): void
    {
        $q = mb_substr($this->query('q'), 0, 80);
        $this->view('admin/customers/index', ['title' => t('Customers'), 'q' => $q, 'results' => Customer::adminList($q, $this->page())]);
    }

    /** One woman, by phone number: with or without an account. */
    public function show(string $phone): void
    {
        $account = Customer::findByPhone($phone);
        $orders = Order::ofPhone($phone, $account ? (int) $account['id'] : null);
        $this->findOr404($account ?? $orders[0] ?? null);
        $this->view('admin/customers/show', [
            'title' => $account['name'] ?? $orders[0]['customer_name'],
            'phone' => $phone,
            'account' => $account,
            'orders' => $orders,
            'sizes' => Customer::sizes($phone),
            'note' => CustomerNote::get($phone),
        ]);
    }

    public function saveNote(string $phone): void
    {
        $this->findOr404(Customer::findByPhone($phone) ?? Order::ofPhone($phone, null)[0] ?? null);
        $order = (int) $this->input('order'); // the note can also be written from an order
        $back = $order ? "/admin/orders/$order" : "/admin/customers/$phone";
        if (!CustomerNote::installed()) {
            Session::flash('error', t('Private notes need one database update first: import database/upgrade-dashboard.sql in phpMyAdmin.'));
            self::redirect($back);
        }
        $v = new Validator($_POST);
        $note = $v->text('note', t('the note'), 2000, false);
        if (!$v->passes()) {
            $this->backWithErrors($back, $v);
        }
        CustomerNote::set($phone, $note);
        Session::flash('success', t($note === '' ? 'Note erased.' : 'Note saved.'));
        self::redirect($back);
    }

    /** Forgotten password: the owner checks who is calling, then reads out a temporary one. */
    public function resetPassword(int $id): void
    {
        $customer = $this->findOr404(Customer::find($id));
        $password = implode('-', str_split((string) random_int(10_000_000, 99_999_999), 4));
        Customer::update($id, ['password_hash' => password_hash($password, PASSWORD_DEFAULT), 'must_change_password' => 1]);
        Session::flash('success', t('Temporary password for :name: :password. It is shown only now. She will choose her own when she signs in.', ['name' => $customer['name'], 'password' => $password]));
        self::redirect('/admin/customers/' . $customer['phone']);
    }

    public function destroy(int $id): void
    {
        $this->findOr404(Customer::find($id));
        Customer::delete($id);
        Session::flash('success', t('Account deleted. Its orders are kept.'));
        self::redirect('/admin/customers');
    }
}
