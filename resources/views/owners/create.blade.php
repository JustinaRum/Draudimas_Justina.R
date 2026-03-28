<?php

<h2>Pridėti savininką</h2>

<form method="POST" action="{{ route('owners.store') }}">
@csrf

<label>Vardas:</label>
<input type="text" name="name">

<label>Pavardė:</label>
<input type="text" name="surname">

<label>Telefonas:</label>
<input type="text" name="phone">

<label>Email:</label>
<input type="email" name="email">

<label>Adresas:</label>
<input type="text" name="address">

<button type="submit">Išsaugoti</button>
</form>
