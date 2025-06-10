<?php

namespace App\Admin\Controllers;

use OpenAdmin\Admin\Controllers\AdminController;
use OpenAdmin\Admin\Form;
use OpenAdmin\Admin\Grid;
use OpenAdmin\Admin\Show;
use \App\Models\Vinyl;

class VinylControllers extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Vinyl';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Vinyl());

        $grid->column('id', __('Id'));
        $grid->column('title', __('Title'));
        $grid->column('artist', __('Artist'));
        $grid->column('genre', __('Genre'));
        $grid->column('description', __('Description'));
        $grid->column('releaseYear', __('ReleaseYear'));
        $grid->column('price', __('Price'));
        $grid->column('stockQuantity', __('StockQuantity'));
        $grid->column('coverImage')->image();
        $grid->column('trackList', __('TrackList'));
        $grid->column('label', __('Label'));
        $grid->column('created_at', __('Created at'));
        $grid->column('updated_at', __('Updated at'));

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
        $show = new Show(Vinyl::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('title', __('Title'));
        $show->field('artist', __('Artist'));
        $show->field('genre', __('Genre'));
        $show->field('description', __('Description'));
        $show->field('releaseYear', __('ReleaseYear'));
        $show->field('price', __('Price'));
        $show->field('stockQuantity', __('StockQuantity'));
        $show->field('coverImage', __('CoverImage'));
        $show->field('trackList', __('TrackList'));
        $show->field('label', __('Label'));
        $show->field('created_at', __('Created at'));
        $show->field('updated_at', __('Updated at'));

        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new Vinyl());

        $form->text('title', __('Title'));
        $form->text('artist', __('Artist'));
        $form->text('genre', __('Genre'));
        $form->textarea('description', __('Description'));
        $form->number('releaseYear', __('ReleaseYear'));
        $form->decimal('price', __('Price'));
        $form->number('stockQuantity', __('StockQuantity'));
        $form->image('coverImage', __('CoverImage'));
        $form->textarea('trackList', __('TrackList'));
        $form->text('label', __('Label'));

        return $form;
    }
}
