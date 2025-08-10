<?php
class Wilayah extends CActiveRecord
{
    public static function model($className=__CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'wilayah';
    }

    public function rules()
    {
        return [
            ['nama', 'required'],
            ['nama', 'length', 'max'=>100],
            ['id, nama', 'safe', 'on'=>'search'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nama' => 'Nama Wilayah',
        ];
    }

    public function search()
    {
        $criteria = new CDbCriteria;
        $criteria->compare('id',$this->id);
        $criteria->compare('nama',$this->nama,true);

        return new CActiveDataProvider($this, [
            'criteria'=>$criteria,
            'pagination'=>['pageSize'=>10],
        ]);
    }
}
    