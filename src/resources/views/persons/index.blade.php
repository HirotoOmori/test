@extends('layouts.app')

@section('title', '人一覧')

@section('content')

    <div class="mb-8">
        <h1 class="text-3xl font-bold tracking-tight">人一覧</h1>
        <p class="mt-1 text-white/50 text-sm">登録された人の管理ページです</p>
    </div>

    {{-- 追加フォーム --}}
    <div class="bg-white/5 border border-white/10 rounded-2xl p-6 mb-8 backdrop-blur-sm">
        <h2 class="text-lg font-semibold mb-4 text-purple-300">新しく追加</h2>
        <form action="{{ route('persons.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="flex flex-col gap-1">
                    <label class="text-xs text-white/50 uppercase tracking-wider">名前 *</label>
                    <input type="text" name="name" required
                           value="{{ old('name') }}"
                           class="bg-white/10 border border-white/20 rounded-lg px-4 py-2 text-sm text-white placeholder-white/30 focus:outline-none focus:border-purple-400 transition-colors"
                           placeholder="田中 太郎">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-xs text-white/50 uppercase tracking-wider">年齢</label>
                    <input type="number" name="age" min="0" max="150"
                           value="{{ old('age') }}"
                           class="bg-white/10 border border-white/20 rounded-lg px-4 py-2 text-sm text-white placeholder-white/30 focus:outline-none focus:border-purple-400 transition-colors"
                           placeholder="30">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-xs text-white/50 uppercase tracking-wider">出身</label>
                    <input type="text" name="from"
                           value="{{ old('from') }}"
                           class="bg-white/10 border border-white/20 rounded-lg px-4 py-2 text-sm text-white placeholder-white/30 focus:outline-none focus:border-purple-400 transition-colors"
                           placeholder="東京">
                </div>
            </div>

            @if ($errors->any())
                <ul class="mt-3 text-red-400 text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>・{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <div class="mt-4">
                <button type="submit"
                        class="bg-purple-600 hover:bg-purple-500 text-white text-sm font-semibold px-6 py-2 rounded-lg transition-colors cursor-pointer">
                    追加する
                </button>
            </div>
        </form>
    </div>

    {{-- 一覧 --}}
    @if ($persons->isEmpty())
        <div class="text-center py-20 text-white/30">
            <p class="text-5xl mb-4">👤</p>
            <p>まだ人が登録されていません</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($persons as $person)
                <div class="bg-white/5 border border-white/10 rounded-2xl p-5 backdrop-blur-sm flex flex-col gap-3">
                    <div>
                        <p class="font-semibold text-lg">{{ $person->name }}</p>
                        <p class="text-sm text-white/50 mt-1">
                            {{ $person->age ? $person->age . ' 歳' : '年齢未設定' }}
                            @if ($person->from)
                                &nbsp;／&nbsp;{{ $person->from }}
                            @endif
                        </p>
                    </div>
                    <form action="{{ route('persons.destroy', $person) }}" method="POST" class="mt-auto">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="text-xs text-red-400/70 hover:text-red-400 transition-colors cursor-pointer">
                            削除する
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif

@endsection
