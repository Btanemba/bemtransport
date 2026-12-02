@include('crud::fields.inc.wrapper_start')
    @if ($entry->user && $entry->user->email)
        <p>Account email: {{ $entry->user->email }}</p>
        @if ((string) session('password_invitation_sent') === (string) $entry->getKey())
            <p>Invitation already sent.</p>
        @endif
        <button type="button" form="person-password-invitation" onclick="this.form.requestSubmit()" class="btn btn-primary">
            <i class="la la-envelope"></i> Send password invitation
        </button>
    @else
        <p>This person does not have a user account with an email address.</p>
    @endif
@include('crud::fields.inc.wrapper_end')

@if ($entry->user && $entry->user->email)
    @push('after_scripts')
        <form id="person-password-invitation" method="post" action="{{ route('person.password-invitation', $entry->getKey()) }}">
            @csrf
        </form>
        @if ((string) session('password_invitation_sent') === (string) $entry->getKey())
            <script>
                jQuery(function ($) {
                    $('#form_tabs a[tab_name="security"]').tab('show');
                });
            </script>
        @endif
    @endpush
@endif
