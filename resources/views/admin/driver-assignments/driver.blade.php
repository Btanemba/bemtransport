@if ($entry->driver)
    @include('admin.persons.column', ['entry' => $entry->driver, 'column' => ['name' => 'person']])
@endif
