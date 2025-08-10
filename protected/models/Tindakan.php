<?php
class Tindakan extends CActiveRecord
{
    public static function model($className=__CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'tindakan';
    }

    public function rules()
    {
        return [
            ['kode, nama, biaya', 'required'],
            ['kode', 'length', 'max'=>10],
            ['nama', 'length', 'max'=>100],
            ['biaya', 'numerical'],
            ['id, kode, nama, biaya', 'safe', 'on'=>'search'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'kode' => 'Kode Tindakan',
            'nama' => 'Nama Tindakan',
            'biaya' => 'Biaya',
        ];
    }

    public function search()
    {
        $criteria = new CDbCriteria;
        $criteria->compare('id',$this->id);
        $criteria->compare('kode',$this->kode,true);
        $criteria->compare('nama',$this->nama,true);
        $criteria->compare('biaya',$this->biaya);

        return new CActiveDataProvider($this, [
            'criteria'=>$criteria,
            'pagination'=>['pageSize'=>10],
        ]);
    }
}
