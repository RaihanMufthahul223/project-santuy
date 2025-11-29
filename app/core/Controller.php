<?php

class Controller
{
    public function view($view, $data = [])
    {
        require_once '../app/view/' . $view . '.php';
    }

    public function model($model)
    {
        require_once '../app/model/' . $model . '.php';
        return new $model;
    }

    public function partial($view, $data = [])
    {
        if (file_exists('../app/view/partials/' . $view . '.php')) {
            require '../app/view/partials/' . $view . '.php';
        } else {
            echo "Partial '$view' not found!";
        }
    }
}
