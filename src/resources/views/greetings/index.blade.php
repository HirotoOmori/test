@extends('layouts.app')

@section('title', '挨拶一覧')

@section('content')

    <div class="mb-8">
        <h1 class="text-3xl font-bold tracking-tight">挨拶一覧</h1>
        <p class="mt-1 text-white/50 text-sm">送った挨拶の一覧と新規追加</p>
    </div>

    {{-- 追加フォーム --}}
    <div class="bg-white/5 border border-white/10 rounded-2xl p-6 mb-8 backdrop-blur-sm">
        <h2 class="text-lg font-semibold mb-4 text-purple-300">挨拶を追加</h2>

        @if ($persons->isEmpty())
            <p class="text-sm text-yellow-400/80">
                先に <a href="{{ route('persons.index') }}" class="underline hover:text-yellow-300">人を登録</a> してください。
            </p>
        @else
            <form action="{{ route('greetings.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1">
                        <label class="text-xs text-white/50 uppercase tracking-wider">相手 *</label>
                        <select name="person_id"
                                class="bg-white/10 border border-white/20 rounded-lg px-4 py-2 text-sm text-white focus:outline-none focus:border-purple-400 transition-colors">
                            @foreach ($persons as $person)
                                <option value="{{ $person->id }}">{{ $person->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-xs text-white/50 uppercase tracking-wider">メッセージ *</label>
                        <input type="text" name="message" required
                               value="{{ old('message') }}"
                               class="bg-white/10 border border-white/20 rounded-lg px-4 py-2 text-sm text-white placeholder-white/30 focus:outline-none focus:border-purple-400 transition-colors"
                               placeholder="こんにちは！">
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
                        送る
                    </button>
                </div>
            </form>
        @endif
    </div>

    {{-- 一覧 --}}
    @if ($greetings->isEmpty())
        <div class="text-center py-20 text-white/30">
            <p class="text-5xl mb-4">💬</p>
            <p>まだ挨拶がありません</p>
        </div>
    @else
        <div class="space-y-3">
            @foreach ($greetings as $greeting)
                <div class="bg-white/5 border border-white/10 rounded-2xl px-6 py-4 backdrop-blur-sm flex items-center justify-between gap-4">
                    <div class="flex items-center gap-4 min-w-0">
                        <div class="w-9 h-9 rounded-full bg-purple-600/50 flex items-center justify-center text-sm font-bold shrink-0">
                            {{ mb_substr($greeting->person->name, 0, 1) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm text-white/50">{{ $greeting->person->name }}</p>
                            <p class="font-medium truncate">{{ $greeting->message }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-6 shrink-0">
                        <span class="text-xs text-white/30 hidden sm:block">{{ $greeting->created_at->format('Y/m/d H:i') }}</span>
                        <form action="{{ route('greetings.destroy', $greeting) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="text-xs text-red-400/70 hover:text-red-400 transition-colors cursor-pointer">
                                削除
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

@endsection
