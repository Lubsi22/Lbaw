<p>Hello {{ $user->name }},</p>

<p>An administrator has updated your account information.</p>

@if(count($changes))
    <p><strong>What changed:</strong></p>
    <ul>
        @foreach($changes as $field => $values)
            <li>
                {{ ucfirst($field) }}:
                "{{ $values['old'] }}" → "{{ $values['new'] }}"
            </li>
        @endforeach
    </ul>
@endif

<p>If you did not expect this change, please contact support.</p>

<p>— JobLens Team</p>
