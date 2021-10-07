
<html>
<table>
    <thead>
    <tr>      
        <th>No.</th>
        <th>Order No.</th>
        <th>Time</th>
        <th>Food_Item</th>
        <th>Price</th>
        <th>Qty</th>
        <th>Order_Status</th>
        <th>total</th>
    </tr>
    </thead>
    <tbody>
    @foreach($orderReports as $key =>$orderReport)
        <tr>
            <td>{{++$key}}</td>
            <td>{{ $orderReport->order_code }}</td>
            <td>{{ $orderReport->created_at }}</td>
            <td>{{ $orderReport->name }}</td>
            <td>{{ $orderReport->price }}</td>
            <td>{{ $orderReport->qty }}</td>
            <td>{{ config('enums.reportStatus.'.$orderReport->order_status )}}</td>
            <td>{{ $orderReport->price * $orderReport->qty}}</td>
        </tr>
    @endforeach
    </tbody>
</table>
</html>