{% macro render(categories) %}
    <ul>
    {% for category in categories %}
        <li>
            {{ category.name }}
            {% if category.children is not empty %}
                {{ _self.render(category.children) }}
            {% endif %}
        </li>
    {% endfor %}
    </ul>
{% endmacro %}
