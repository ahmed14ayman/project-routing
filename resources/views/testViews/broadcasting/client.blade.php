<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite('resources/js/app.js')
</head>
<body>
    <script>
        var orderId = 1 ;
        // client code, Echo.channel == public 
        window.onload = function(){
            Echo.private(`channel-name-${orderId}`)
            .listen('ForPusherEvent',(e)=> {
                console.log(e.order.status);
            })
        }


    </script>
</body>
</html>