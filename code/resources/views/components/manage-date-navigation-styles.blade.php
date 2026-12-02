@once
    <style>
        .manage-date-navigation input[type="date"] { max-width: 190px; }

        @media (max-width: 767.98px) {
            div.manage-date-navigation {
                display: grid;
                grid-template-columns: auto minmax(0, 1fr) auto;
                gap: 0.25rem;
            }

            .manage-date-navigation > .manage-date-controls { gap: 0.25rem; }
            .manage-date-navigation > .manage-date-controls > button { flex-shrink: 0; }
            .manage-date-navigation input[type="date"] {
                min-width: 0;
                max-width: none;
                padding-inline: 0.375rem;
            }
        }
    </style>
@endonce
