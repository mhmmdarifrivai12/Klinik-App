<?php
class Obat extends CActiveRecord
{
    public static function model($className=__CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'obat';
    }

    public function rules()
    {
        return [
            ['nama, harga, stok', 'required'],
            ['nama', 'length', 'max'=>100],
            ['harga', 'numerical'],
            ['stok', 'numerical', 'integerOnly'=>true, 'min'=>0],
            ['kode', 'length', 'max'=>10],
            ['kode', 'unique', 'allowEmpty'=>true],
            ['id, kode, nama, harga, stok', 'safe', 'on'=>'search'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'kode' => 'Kode Obat',
            'nama' => 'Nama Obat',
            'harga' => 'Harga',
            'stok' => 'Stok',
        ];
    }

    public function search()
    {
        $criteria = new CDbCriteria;
        $criteria->compare('id',$this->id);
        $criteria->compare('kode',$this->kode,true);
        $criteria->compare('nama',$this->nama,true);
        $criteria->compare('harga',$this->harga);
        $criteria->compare('stok',$this->stok);

        return new CActiveDataProvider($this, [
            'criteria'=>$criteria,
            'pagination'=>['pageSize'=>10],
        ]);
    }
}
