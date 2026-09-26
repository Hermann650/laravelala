<div style ="overflow-x: auto">
    <table class = "table table-bordered">
        <thead class = "text-center">
            <tr>
                <th>Name: </th>
                <th>Capacity: </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $d)
            <tr>
                <th>{{$d->name}}</th>
                <th>{{$d->capacity}}</th>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>