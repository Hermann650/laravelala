<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- BS5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</head>
<body>
    <div class="card m-4 p-3">
        <h1>Welcome to {{$resto}}</h1>
        <p>{{$address->streetname}} {{$address->cityname}}</p>
        <h6>Today's offers: </h6>
        <ul>
        @foreach($promo as $pr)
            <li>{{$pr}}</li>
        @endforeach
        </ul>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Menu</th>
                    <th scope="col">Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach($menu as $idx => $mn)
                    <tr>
                        <th scope="row">{{$idx + 1}}</th>
                        <td>{{$mn->food}}</td>
                        <td>{{$mn->price}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>