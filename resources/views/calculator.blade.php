<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Laravel Rekenmachine</title>
    <style>
        body { font-family: Arial; max-width: 600px; margin: 40px auto; }
        input, select, button { margin: 5px; padding: 8px; }
        ul { list-style: none; padding: 0; }
        li { background: #f8f8f8; margin: 4px 0; padding: 6px; border-radius: 6px; }
        .result { background: #d4edda; padding: 10px; border-radius: 8px; margin-top: 10px; }
    </style>
</head>
<body>
<h1>Laravel Rekenmachine</h1>

<form method="POST" action="/">
    @csrf
    <input type="number" step="any" name="getal1" placeholder="Getal 1" required>
    <select name="operator">
        <option value="+">+</option>
        <option value="-">−</option>
        <option value="*">×</option>
        <option value="/">÷</option>
    </select>
    <input type="number" step="any" name="getal2" placeholder="Getal 2" required>
    <button type="submit">Bereken</button>
</form>

@if ($errors->any())
    <p style="color:red;">Ongeldige invoer, controleer de velden.</p>
@endif

@if ($result)
    <div class="result">
        <strong>Resultaat:</strong> {{ $result }}
    </div>
@endif

<h3>Laatste berekeningen</h3>
<ul>
    @foreach ($calculations as $calc)
        <li>
            {{ $calc->a }} {{ $calc->operator }} {{ $calc->b }} = {{ $calc->result }}
            <small>({{ $calc->created_at->format('H:i') }})</small>
        </li>
    @endforeach
</ul>
</body>
</html>
