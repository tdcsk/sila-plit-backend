<h2>Новая заявка №{{ $request->id }}</h2>

<p><strong>Тип:</strong> {{ $request->type->label() }}</p>
<p><strong>Имя:</strong> {{ $request->name }}</p>
<p><strong>Телефон:</strong> {{ $request->phone }}</p>

@if(!empty($request->meta))
    <h3>Дополнительные данные</h3>
    <ul>
        @foreach($request->meta as $key => $value)
            <li><strong>{{ $key }}:</strong> {{ $value }}</li>
        @endforeach
    </ul>
@endif
