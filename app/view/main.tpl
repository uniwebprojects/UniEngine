@extends('layouts.layout')

@section('main')
    <!-- Ana İçerik -->
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8">
                {{ $data->lang ?? 'dil yok' }}
                <h1>Hoşgeldiniz!</h1>
                <p>Bu, basit bir Bootstrap şablonu ile oluşturulmuş bir sayfadır. Burada metinler, başlıklar ve içerikler gibi temel öğeleri görebilirsiniz. Bootstrap'in sunduğu grid yapısı ile kolayca düzenlemeler yapabilirsiniz.</p>
                <p>Yukarıdaki menüden sayfalara geçiş yapabilirsiniz. Bu şablonun üzerinde oynama yaparak kendi projelerinizi oluşturabilirsiniz.</p>
            </div>
            <div class="col-md-4">
                <h2>Yan Panel</h2>
                <p>Burada yan panelin içeriği bulunuyor. Bu alanı, örneğin duyurular, haberler veya sosyal medya bağlantıları gibi ek bilgiler için kullanabilirsiniz.</p>
            </div>
        </div>
    </div>
@endsection