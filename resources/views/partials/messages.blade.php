@if(session('success'))
    <p role="status" class="notice">@include('partials.icon',['icon'=>'ok']) {{ session('success') }}</p>
@endif
@if($errors->any())
    <div role="alert">
        <strong>{{ $errors->has('delete') ? 'لم يُحذف السجل' : 'يرجى مراجعة البيانات' }}</strong>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
