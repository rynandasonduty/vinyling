<?php

namespace App\Admin\Controllers;

use OpenAdmin\Admin\Controllers\AdminController;
use OpenAdmin\Admin\Form;
use OpenAdmin\Admin\Grid;
use OpenAdmin\Admin\Show;
// UBAH: Kita panggil Model Order dan User, bukan Sales
use \App\Models\Order;
use \App\Models\User;

class SalesControllers extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Sales & Orders';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        // Menggunakan Model Order untuk mengambil data dari tabel 'orders'
        $grid = new Grid(new Order());

        $grid->column('id', __('Id'))->sortable();
        $grid->column('order_number', __('Order Number'))->copyable();
        // Menampilkan nama pelanggan dari relasi 'user' di Model Order
        $grid->column('user.name', __('Customer'));
        $grid->column('total_amount', __('Total Amount'))->display(function ($price) {
            return '$ ' . number_format($price, 0, ',', '.');
        })->sortable();

        // Memberi label warna pada status pesanan
        $grid->column('status', __('Status'))->label([
            'pending' => 'warning',
            'completed' => 'success',
            'cancelled' => 'danger',
        ]);
        $grid->column('created_at', __('Order Date'))->sortable();

        // Menonaktifkan tombol "Create" karena order biasanya dibuat dari sisi pengguna
        $grid->disableCreateButton();

        // Menambahkan filter untuk pencarian
        $grid->filter(function($filter){
            $filter->disableIdFilter();
            $filter->like('order_number', 'Order Number');
            $filter->like('user.name', 'Customer Name');
            $filter->equal('status')->select(['pending' => 'Pending', 'completed' => 'Completed', 'cancelled' => 'Cancelled']);
        });

        return $grid;
    }

    /**
     * Make a show builder.
     *
     * @param mixed $id
     * @return Show
     */
    protected function detail($id)
    {
        // Menggunakan Model Order untuk mencari data berdasarkan ID
        $show = new Show(Order::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('order_number', __('Order Number'));
        $show->field('user.name', __('Customer'));
        $show->field('total_amount', __('Total Amount'))->as(function ($price) {
            return '$ ' . number_format($price, 0, ',', '.');
        });
        $show->field('status', __('Status'))->label();
        $show->field('created_at', __('Created at'));
        $show->field('updated_at', __('Updated at'));

        // Menampilkan tabel produk yang dibeli dari relasi 'items'
        $show->relation('items', __('Products Purchased'), function ($items) {
            $items->title();
            $items->artist();
            $items->quantity();
            $items->price()->display(fn($price) => '$ '.number_format($price));
            $items->disableActions();
            $items->disablePagination();
            $items->disableFilter();
        });

        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        // Menggunakan Model Order untuk membuat form
        $form = new Form(new Order());

        // Menampilkan info yang tidak bisa diubah
        $form->display('order_number', __('Order Number'));
        $form->display('user.name', __('Customer'));

        // Field utama yang bisa diedit oleh admin
        $form->select('status', __('Status'))->options([
            'pending' => 'Pending',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
        ])->required();

        // Menonaktifkan beberapa tombol form yang tidak relevan
        $form->tools(function (Form\Tools $tools) {
            $tools->disableDelete();
            $tools->disableView();
        });
        $form->footer(function ($footer) {
            $footer->disableReset();
        });

        return $form;
    }
}