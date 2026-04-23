@extends('layout.master')
@section('title','Shop @Garden')

@section('konten')


    <h1>BUAT ACCOUNT BARU</h1>
    <h3> Sign Up Form </h3>
     <form action="/welcome" method="POST">
        @csrf
        <!-- First Name -->
        <label>First name:</label><br>
        <input type="text" name="firstname"><br><br>

        <!-- Last Name -->
        <label>Last name:</label><br>
        <input type="text" name="lastname"><br><br>

        <!-- Gender -->
        <label>Gender:</label><br>
        <input type="radio" name="gender" value="male"> Male <br>
        <input type="radio" name="gender" value="female"> Female <br>
        <input type="radio" name="gender" value="other"> Other <br><br>

          <!-- Nationality -->
        <label>Nationality:</label><br>
        <select name="nationality">
            <option value="indonesian">Indonesian</option>
            <option value="malaysian">Malaysian</option>
            <option value="singaporean">Singaporean</option>
        </select><br><br>

        <!-- Language -->
        <label>Language Spoken:</label><br>
        <input type="checkbox" name="language" value="bahasa"> Bahasa Indonesia <br>
        <input type="checkbox" name="language" value="english"> English <br>
        <input type="checkbox" name="language" value="other"> Other <br><br>

        <!-- Bio -->
        <label>Bio:</label><br>
        <textarea rows="5" cols="40"></textarea><br><br>

        <!-- Button -->
        <input type="submit" name="register" value="Sign Up" >
</form>
@endsection