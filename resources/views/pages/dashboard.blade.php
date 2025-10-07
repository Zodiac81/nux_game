@extends('layouts.main')

@section('title', 'Lucky Game Page')

@section('content')
    <div class="container mt-5">
        <div class="row text-center">
            <div class="col-md-4">
                <form id="game-form" action="{{ route('imfeelinglucky', $link) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-block">I'm feeling lucky</button>
                </form>
                <div id="game-result" class="mt-3">
                    @if(session('result'))
                        <div class="alert alert-info">
                            Number: {{ session('result')['number'] }} <br>
                            Result: {{ session('result')['result'] }} <br>
                            Win: {{ session('result')['amount'] }}
                        </div>
                    @endif
                </div>
            </div>
            <div class="col-md-4">
                @if(session('message'))
                    <div class="alert alert-success" role="alert">
                        <p>{{ session('message') }}</p>
                    </div>
                @endif
                <form action="{{ route('link.regenerate', $link) }}" method="POST" class="mb-3">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-block">Regenerate Link</button>
                </form>

                <form action="{{ route('link.deactivate', $link) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-block">Deactivate Link</button>
                </form>
            </div>

            <div class="col-md-4">
                <form action="{{ route('history', $link) }}" method="GET">
                    <button type="submit" class="btn btn-secondary btn-block">History</button>
                </form>

                @if(session('history'))
                    <div class="mt-3">
                        <ul class="list-group">
                            @foreach(session('history') as $item)
                                <li class="list-group-item">
                                    Number: {{ $item['number'] }} <br>
                                    Result: {{ $item['result'] }} <br>
                                    Win: {{ $item['amount'] }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
