<?php
class Pegawai extends CActiveRecord
{
    public static function model($className=__CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'pegawai';
    }

    public function rules()
    {
        return [
            ['nama', 'required'],
            ['nama, jabatan', 'length', 'max'=>100],
            ['no_hp', 'length', 'max'=>20],
            ['alamat', 'safe'],
            ['user_id', 'numerical', 'integerOnly'=>true],
            ['id, user_id, nama, jabatan, no_hp, alamat', 'safe', 'on'=>'search'],
        ];
    }

    public function relations()
    {
        return [
            'user' => [self::BELONGS_TO, 'Users', 'user_id'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User',
            'nama' => 'Nama Pegawai',
            'jabatan' => 'Jabatan',
            'no_hp' => 'No. HP',
            'alamat' => 'Alamat',
        ];
    }

    public function search()
    {
        $criteria = new CDbCriteria;

        $criteria->compare('id', $this->id);
        $criteria->compare('user_id', $this->user_id);
        $criteria->compare('nama', $this->nama, true);
        $criteria->compare('jabatan', $this->jabatan, true);
        $criteria->compare('no_hp', $this->no_hp, true);
        $criteria->compare('alamat', $this->alamat, true);

        return new CActiveDataProvider($this, [
            'criteria' => $criteria,
            'pagination' => ['pageSize' => 10],
        ]);
    }
}
