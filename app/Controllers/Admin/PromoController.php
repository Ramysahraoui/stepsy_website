<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;
use App\Models\PromoCode;

final class PromoController extends Controller
{
    protected string $layout = 'admin';

    public function __construct()
    {
        if (!PromoCode::installed()) {
            Session::flash('error', t('Promo codes need one database update first: import database/upgrade-dashboard.sql in phpMyAdmin.'));
            self::redirect('/admin');
        }
    }

    public function index(): void
    {
        $this->view('admin/promos/index', ['title' => t('Promo codes'), 'rows' => PromoCode::withUses()]);
    }

    public function create(): void
    {
        $this->view('admin/promos/form', ['title' => t('New promo code'), 'row' => null]);
    }

    public function edit(int $id): void
    {
        $this->view('admin/promos/form', ['title' => t('Edit promo code'), 'row' => $this->findOr404(PromoCode::find($id))]);
    }

    public function store(): void
    {
        $this->save(null);
    }

    public function update(int $id): void
    {
        $this->findOr404(PromoCode::find($id));
        $this->save($id);
    }

    public function destroy(int $id): void
    {
        $this->findOr404(PromoCode::find($id));
        PromoCode::delete($id);
        Session::flash('success', t('Promo code deleted. Orders that used it keep their discount.'));
        self::redirect('/admin/promos');
    }

    private function save(?int $id): void
    {
        $v = new Validator($_POST);
        $code = PromoCode::normalize($v->text('code', t('a code'), 20));
        if ($code !== '' && !preg_match('/^[A-Z0-9-]{3,20}$/D', $code)) {
            $v->fail('code', t('Use 3 to 20 letters without accents, digits or dashes.'));
        }
        $kind = $this->input('kind');
        if (!isset(PromoCode::KINDS[$kind])) {
            $v->fail('kind', t('Choose what the code gives.'));
        }
        $value = $kind === 'delivery' ? 0.0 : $v->number('value', t('the discount'), 1, $kind === 'percent' ? 90 : 999999);
        $ends = $this->input('ends_on');
        if ($ends !== '' && (\DateTimeImmutable::createFromFormat('!Y-m-d', $ends) ?: null)?->format('Y-m-d') !== $ends) {
            $v->fail('ends_on', t('Choose a date.'));
        }
        $uses = $v->number('max_uses', t('the number of uses'), 1, 1000000, false);
        $data = [
            'code' => $code,
            'kind' => $kind,
            'value' => $value,
            'min_subtotal' => $v->number('min_subtotal', t('the minimum'), 0, 9999999, false) ?? 0,
            'max_uses' => $uses === null ? null : (int) $uses,
            'once_per_phone' => (int) isset($_POST['once_per_phone']),
            'ends_on' => $ends ?: null,
            'is_active' => (int) isset($_POST['is_active']),
        ];
        if ($v->passes()) {
            try {
                $id ? PromoCode::update($id, $data) : PromoCode::create($data);
            } catch (\PDOException $e) {
                if ($e->getCode() !== '23000') {
                    throw $e;
                }
                $v->fail('code', t('This code already exists.'));
            }
        }
        if (!$v->passes()) {
            $this->backWithErrors('/admin/promos/' . ($id ?? 'new'), $v);
        }
        Session::flash('success', t('Promo code :code saved.', ['code' => $code]));
        self::redirect('/admin/promos');
    }
}
