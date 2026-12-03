@extends(backpack_view('blank'))

@section('header')
    <section class="container-fluid mb-3" bp-section="page-header">
        <h1 bp-section="page-heading">Record cash payment</h1>
    </section>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body">
                    <p>Passenger: <strong>{{ $cardRequest->person->full_name }}</strong></p>
                    <p>Amount due: <strong>{{ $cardRequest->fee_currency }} {{ $cardRequest->fee_amount }}</strong></p>
                    <p>Only record this payment after receiving the cash from the passenger.</p>
                    <form method="post" action="{{ route('card-request.payment.store', $cardRequest->getKey()) }}">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="payment-reference">Receipt reference (optional)</label>
                            <input id="payment-reference" name="reference" type="text" maxlength="100"
                                class="form-control @error('reference') is-invalid @enderror" value="{{ old('reference') }}">
                            @error('reference')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button class="btn btn-primary" type="submit">Confirm cash received</button>
                        <a class="btn btn-secondary" href="{{ backpack_url('card-request') }}">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
