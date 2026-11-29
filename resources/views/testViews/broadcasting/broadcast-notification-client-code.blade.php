<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite('resources/js/app.js')
</head>
<body>
    <script>
       var userId = 3; 
       window.onload = function(){
            Echo.private(`App.Models.User.${userId}`)
            .notification((notification)=> {
                console.log(notification.status);
            })
       }
    </script>
</body>
</html>