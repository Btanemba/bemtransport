@include('crud::fields.upload')

@push('crud_fields_styles')
    <style>
        .person-document-field .existing-file {
            display: flex;
            align-items: center;
            gap: 12px;
            width: min(100%, 520px);
            min-height: 58px;
            padding: 8px 10px 8px 14px;
            border: 1px solid #dce2e7;
            border-radius: 6px;
            background: #f8fafb;
        }
        .person-document-field .existing-file::before {
            content: '\f15c';
            font-family: 'Line Awesome Free';
            font-weight: 900;
            font-size: 22px;
            color: #536d79;
        }
        .person-document-field .existing-file > a:first-of-type {
            flex: 1;
            min-width: 0;
            overflow: hidden;
            padding: 0;
            font-weight: 600;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .person-document-field .existing-file .file_clear_button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            padding: 0;
            color: #b42318;
            background: transparent;
        }
        .person-document-field .existing-file .file_clear_button:hover {
            background: #fee4e2;
        }
        .person-document-field .backstrap-file {
            max-width: 520px;
        }
        .person-document-field .help-block {
            margin-top: 6px;
            color: #667085;
            font-size: 0.875rem;
        }
    </style>
@endpush
