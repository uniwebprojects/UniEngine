{% extends 'layouts/layout.tpl' %}

{% block title %} Main page {% endblock %}

{% block main %}
    <!-- Ana İçerik -->
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8">
                <p>{{ data.lang|default('dil yok') }}</p>
                <h1>Hoşgeldiniz!</h1>
                <p>Bu, basit bir Bootstrap şablonu ile oluşturulmuş bir sayfadır...</p>
            </div>
            <div class="col-md-4">
                <h2>Yan Panel</h2>
                <p>Burada yan panelin içeriği bulunuyor.</p>
            </div>
            <div>
                {% import 'categories.tpl' as categories %}

                {{ categories.render(data.categories) }}
            </div>
        </div>
    </div>
{% endblock %}
