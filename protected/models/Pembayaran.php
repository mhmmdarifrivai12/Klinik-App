<?php
class Pembayaran extends CActiveRecord
{
    public static function model($className=__CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'pembayaran';
    }

    public function rules()
    {
        return [
            ['kunjungan_id, total_bayar', 'required'],
            ['total_tindakan, total_obat, total_bayar', 'numerical'],
            ['kasir_id', 'numerical', 'integerOnly'=>true],
            ['tanggal_bayar', 'safe'],
            ['id, kunjungan_id, total_tindakan, total_obat, total_bayar, tanggal_bayar, kasir_id', 'safe', 'on'=>'search'],
        ];
    }

    public function relations()
    {
        return [
            'kunjungan' => [self::BELONGS_TO, 'Kunjungan', 'kunjungan_id'],
            'kasir' => [self::BELONGS_TO, 'Pegawai', 'kasir_id'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'kunjungan_id' => 'Kunjungan',
            'total_tindakan' => 'Total Tindakan',
            'total_obat' => 'Total Obat',
            'total_bayar' => 'Total Bayar',
            'tanggal_bayar' => 'Tanggal Bayar',
            'kasir_id' => 'Kasir',
        ];
    }

    public function search()
    {
        $criteria = new CDbCriteria;
        $criteria->with = ['kunjungan', 'kasir'];
        $criteria->compare('t.id', $this->id);
        $criteria->compare('kunjungan.id', $this->kunjungan_id);
        $criteria->compare('kasir.nama', $this->kasir ? $this->kasir->nama : '', true);

        return new CActiveDataProvider($this, [
            'criteria'=>$criteria,
            'pagination'=>['pageSize'=>10],
        ]);
    }
}
