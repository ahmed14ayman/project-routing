<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>SPA blog post</title>
    @vite(['resources/css/spa.css','resources/js/app.js','resources/js/spa.js','resources/js/spa-html.js'])
</head>
<body>
    <h1>Posts</h1>
    <button id="loginButton">Login</button>
    <button id="getPostsButton">Get Posts</button>
    <button id="addPostButton">Add Post</button>

    <div id="output"></div>
</body>
</html>