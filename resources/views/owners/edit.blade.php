<?php

<h2>Redaguoti savininką</h2>

<form method="POST" action="{{ route('owners.update', $owner->id) }}">
@csrf
@method('PUT')

<label>Vardas:</label>
<input type="text" name="name" value="{{ $owner->name }}">

<label>Pavardė:</label>
<input type="text" name="surname" value="{{ $owner->surname }}">

<label>Telefonas:</label>
<input type="text" name="phone" value="{{ $owner->phone }}">

<label>Email:</label>
<input type="email" name="email" value="{{ $owner->email }}">

<label>Adresas:</label>
<input type="text" name="address" value="{{ $owner->address }}">

<button type="submit">Atnaujinti</button>
</form>
