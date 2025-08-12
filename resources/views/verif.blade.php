@extends('layouts.public')
@section('title','Keabsahan')
@section('isi')
<style>
	#pdf-wrapper {
		width: 100%;
		height: 600px;
		overflow: auto; /* Mengizinkan scrolling */
		border: 1px solid black;
	}
	.pdf-page {
		width: 100%;
		margin-bottom: 10px;
		border: 1px solid black;
	}
	#pdf-wrapper {
		-webkit-overflow-scrolling: touch; /* Memungkinkan scrolling lebih halus di perangkat mobile */
	}
</style>
<div class="container-login100">
	<div class="row">
		<div class="col-md-4">
			<h3 style="color:#1a9ed6;">
				{{ $pages ? $pages->title : 'Keabsahan' }}
			</h3>
			@if($status == 200)
				<table class="table">
					<tr>
						<th>Nama Dokumen</th>
						<th> : {{$data['nama_dokumen']}}</th>
					</tr>
					<tr>
						<th>Jumlah Signature</th>
						<th> : {{$data['jumlah_signature']}}</th>
					</tr>
					<tr>
						<th>Notes</th>
						<th> : {{$data['notes']}}</th>
					</tr>
					<tr>
						<th>Signature Field</th>
						<th> : {{$data['details'][0]['signature_field']}}</th>
					</tr>
					<tr>
						<th>Signature Name</th>
						<th> : {{$data['details'][0]['info_signer']['signer_name']}}</th>
					</tr>
					<tr>
						<th>Signature Cert Validity</th>
						<th> : {{$data['details'][0]['info_signer']['signer_cert_validity']}}</th>
					</tr>
					<tr>
						<th>Signed In</th>
						<th> : {{$data['details'][0]['signature_document']['signed_in']}}</th>
					</tr>
					
				</table>
			@elseif ($status == 422)
				<h3>Dokumen Sudah Tidak Valid</h3>
			@else
				<h3>Dokumen Tidak Memiliki TTE atau Belum Dilakukan TTE</h3>
			@endif	
		</div>
		<div class="col-md-4">
			<h3 style="color:#1a9ed6;">Preview LHU Hasil TTE</h3>
			<div id="pdf-wrapper"></div>
		</div>
		<div class="col-md-4">			
        	@include('page.img_right')
		</div>
	</div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.11.338/pdf.min.js"></script>
<script>
    document.onkeydown = function(e) {
        if (e.ctrlKey && (e.key === 'p' || e.key === 's')) {
            e.preventDefault();
            e.stopImmediatePropagation();
        }
    };
</script>
<script>
	const url = "{{ url('tte/pdf-viewer/'.$name) }}";

	// Menggunakan PDF.js untuk merender PDF
	pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.11.338/pdf.worker.min.js';
	const loadingTask = pdfjsLib.getDocument(url);

	loadingTask.promise.then(pdf => {
		const pdfWrapper = document.getElementById('pdf-wrapper');

		for (let pageNumber = 1; pageNumber <= pdf.numPages; pageNumber++) {
			pdf.getPage(pageNumber).then(page => {
				const scale = 1.5;
				const viewport = page.getViewport({ scale: scale });

				// Buat elemen canvas untuk setiap halaman
				const canvas = document.createElement('canvas');
				canvas.className = 'pdf-page';
				pdfWrapper.appendChild(canvas);

				const context = canvas.getContext('2d');
				canvas.height = viewport.height;
				canvas.width = viewport.width;

				const renderContext = {
					canvasContext: context,
					viewport: viewport
				};
				page.render(renderContext);
			});
		}
	}).catch(error => {
		console.error('Error loading PDF: ' + error);
	});
</script>
@endsection