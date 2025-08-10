<?php

class TestController extends Controller
{
    public function actionIndex()
    {
        // Query semua data dari tabel users
        $data = Yii::app()->db->createCommand("SELECT * FROM users")->queryAll();

        // Tampilkan dalam format sederhana
        echo "<pre>";
        print_r($data);
        echo "</pre>";
    }
}
