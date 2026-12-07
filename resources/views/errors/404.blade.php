@php
    $msg = isset($exception) ? $exception->getMessage() : '';
@endphp
@include('errors.layout', ['code' => '404', 'heading' => 'Страница не найдена', 'text' => $msg !== '' ? $msg : 'Запрошенная страница не существует или недоступна.'])
