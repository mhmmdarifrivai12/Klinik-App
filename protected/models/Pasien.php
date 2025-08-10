<?php
class Pasien extends CActiveRecord
{
    public $jenis_kunjungan; // untuk form

    public static function model($className=__CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'pasien';
    }

    public function rules()
    {
        return [
            ['nama, jenis_kelamin, wilayah_id, no_hp', 'required'],
            ['tanggal_lahir', 'date', 'format'=>'yyyy-MM-dd', 'allowEmpty'=>true],
            ['jenis_kelamin', 'in', 'range'=>['L', 'P']],
            ['kode', 'unique'],
            ['kode', 'length', 'max'=>10],
            ['nama', 'length', 'max'=>100],
            ['no_hp', 'length', 'max'=>20],
            ['alamat', 'safe'],
            ['wilayah_id', 'numerical', 'integerOnly'=>true],
            ['jenis_kunjungan', 'safe'],
        ];
    }

    public function relations()
    {
        return [
            'wilayah' => [self::BELONGS_TO, 'Wilayah', 'wilayah_id'],
            'kunjungans' => [self::HAS_MANY, 'Kunjungan', 'pasien_id'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'kode' => 'Kode Pasien',
            'nama' => 'Nama Pasien',
            'tanggal_lahir' => 'Tanggal Lahir',
            'jenis_kelamin' => 'Jenis Kelamin',
            'alamat' => 'Alamat',
            'wilayah_id' => 'Wilayah',
            'no_hp' => 'No HP',
            'jenis_kunjungan' => 'Jenis Kunjungan',
        ];
    }

    // Generate kode pasien otomatis sebelum insert
    protected function beforeSave()
    {
        if ($this->isNewRecord) {
            $this->kode = $this->generateKodePasien();
        }
        return parent::beforeSave();
    }

    private function generateKodePasien()
    {
        // Ambil kode pasien terakhir dan generate increment
        $last = $this->find([
            'order' => 'id DESC',
            'select' => 'kode',
        ]);

        if ($last && preg_match('/PSN(\d+)/', $last->kode, $matches)) {
            $num = intval($matches[1]) + 1;
        } else {
            $num = 1;
        }
        return 'PSN' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    // **Method search untuk CGridView dan filter**
    public function search()
    {
        $criteria = new CDbCriteria;

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.kode', $this->kode, true);
        $criteria->compare('t.nama', $this->nama, true);
        $criteria->compare('t.jenis_kelamin', $this->jenis_kelamin);
        $criteria->compare('t.wilayah_id', $this->wilayah_id);
        $criteria->compare('t.no_hp', $this->no_hp, true);

        // Kalau pakai relasi join
        $criteria->with = ['wilayah'];
        // Contoh filter wilayah berdasarkan nama wilayah:
        if (!empty($this->wilayah_id)) {
            $criteria->compare('wilayah.nama', $this->wilayah_id, true);
        }

        return new CActiveDataProvider($this, [
            'criteria' => $criteria,
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'defaultOrder' => 't.id DESC',  // <-- perbaikan di sini
                'attributes' => [
                    'id',
                    'kode',
                    'nama',
                    'jenis_kelamin',
                    'wilayah_id' => [
                        'asc' => 'wilayah.nama ASC',
                        'desc' => 'wilayah.nama DESC',
                    ],
                    'no_hp',
                ],
            ],
        ]);
    }
}
