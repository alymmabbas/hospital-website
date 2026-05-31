@extends('layouts.layout')

@section('content')
<a href="{{ route('patient.profile') }}" class="btn btn-secondary btn-sm">← Back to Profile</a>

@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif
<h1>{{__('message.prescription')}}</h1>

<p>{{__('message.doctor')}}:  {{ $prescription->doctor->name }}</p>
<p>{{__('message.date')}}: {{ $prescription->created_at->format('Y-m-d') }}</p>
<p>{{__('message.Diagnosis')}}: {{ $prescription->diagnosis }}</p>
<p>{{__('message.notes')}}: {{ $prescription->notes }}</p>

<hr>

<h2>{{__('message.Medications')}}</h2>
{{-- 
@forelse($prescription->items as $item)
    <p> {{ $item->product->name }}</p>
    <p>Dosage: {{ $item->dose }}</p>
    <p>Duration: {{ $item->duration }}</p>
    <p>Instructions: {{ $item->instructions }}</p>
    <br>
@empty
    <p>No medications added.</p>
@endforelse

<hr>


<form method="POST" action="{{ route('patient.orders.store') }}">
    @csrf
    <input type="hidden" name="prescription_id" value="{{ $prescription->id }}">

    @foreach($prescription->items as $item)
        <input type="hidden" name="products[]" value="{{ $item->product_id }}">
        <input type="hidden" name="quantities[]" value="1">
    @endforeach

    <button type="submit">Order All Medications</button>
</form> --}}

<form method="POST" action="{{ route('patient.orders.store') }}">
    @csrf
    <input type="hidden" name="prescription_id" value="{{ $prescription->id }}">

    @php $total = 0; @endphp

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>{{__('message.Medications')}}</th>
                <th>"{{ __('message.dosage') }}""</th>
                <th>{{ __('message.Duration') }}</th>
                <th>{{__('message.price')}}</th>
                <th>{{__('message.Quantity')}}</th>
                <th>{{__('message.Subtotal')}}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($prescription->items as $item)
                @php $total += $item->product->price; @endphp
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->dose }}</td>
                    <td>{{ $item->duration }}</td>
                    <td>${{ $item->product->price }}</td>
                    <td>
                        <input type="hidden" name="products[]" value="{{ $item->product_id }}">
                        <input type="number" 
                               name="quantities[]" 
                               value="1" 
                               min="1" 
                               max="{{ $item->product->quantity }}"
                               class="qty-input"
                               data-price="{{ $item->product->price }}"
                               style="width:60px">
                    </td>
                    <td class="subtotal">${{ $item->product->price }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">{{__('message.No medications')}}.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>
    <h3>{{__('message.total')}}: $<span id="total">{{ $total }}</span></h3>

    <br>
    <button type="submit">{{__('message.Place Order')}}</button>
</form>

{{-- Live total calculation --}}
<script>
document.querySelectorAll('.qty-input').forEach(input => {
    input.addEventListener('input', function() {
        updateTotal();
    });
});

function updateTotal() {
    let total = 0;
    document.querySelectorAll('.qty-input').forEach((input, index) => {
        const price = parseFloat(input.dataset.price);
        const qty = parseInt(input.value) || 1;
        const subtotal = price * qty;
        total += subtotal;

        // Update subtotal cell
        document.querySelectorAll('.subtotal')[index].textContent = '$' + subtotal.toFixed(2);
    });

    document.getElementById('total').textContent = total.toFixed(2);
}
</script>


@endsection