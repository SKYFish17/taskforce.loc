<?php

namespace app\controllers;

use taskforce\classes\fixtures\CsvSqlConverter;
use yii\db\Exception;
use yii\web\Controller;

class ContactsController extends Controller
{
    public function actionIndex() {
        $converter = new CsvSqlConverter('../data', '../sql', 'taskforce');
        $result = $converter->convertFiles();
        print_r($result);

        \Yii::$app->db->open();
    }
}