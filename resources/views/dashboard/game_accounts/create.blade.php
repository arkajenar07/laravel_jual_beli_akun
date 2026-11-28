<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Create Game Account</h1>

    form action="{{ route('game_accounts.store') }}" method="POST">
        @csrf
        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required><br>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required><br>

        <label for="additional_info">Additional Info (JSON format):</label>
        <textarea name="additional_info" id="additional_info"></textarea><br>

        <button type="submit">Create</button>
    </form>
</body>
</html>
