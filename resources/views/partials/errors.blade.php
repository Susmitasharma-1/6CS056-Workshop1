@if ($errors->any())
    <div class="alert alert-error" role="alert">
        <p class="font-semibold">Please correct the following errors:</p>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
