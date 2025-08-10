<?php
/* @var $this SiteController */

$this->pageTitle = Yii::app()->name;
?>

<style>
	.image-jumbotron {
		background: url('https://i.ibb.co.com/ZRh5yv5T/6417181.jpg') no-repeat center center;
		background-size: cover;
		color: white;
		text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.7);
		min-height: 350px;
		display: flex;
		justify-content: center;
		align-items: center;
		border-radius: 0.5rem;
		padding: 1rem;
		text-align: center;
	}

	/* Media Query untuk layar kecil */
	@media (max-width: 576px) {
		.image-jumbotron {
			min-height: 200px;
			/* lebih kecil supaya tidak terlalu tinggi di HP */
			padding: 0.5rem;
		}

		.image-jumbotron h1 {
			font-size: 1.5rem;
			/* kecilkan font */
		}

		.image-jumbotron p.lead {
			font-size: 1rem;
			/* kecilkan font */
		}
	}
</style>

<div class="container mt-4">
	<div class="jumbotron image-jumbotron p-4 rounded text-white d-flex flex-column justify-content-center align-items-center"
		style="height: 300px;">
		<!-- kosong saja, atau bisa tambah teks di sini juga -->
	</div>
</div>