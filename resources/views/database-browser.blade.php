<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Database Browser</title>

    <style>
        body {
            font-family: Tahoma, Arial, sans-serif;
            padding: 30px;
            background: #f5f5f5;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        select,
        button {
            padding: 10px;
            font-size: 14px;
        }

        select {
            min-width: 300px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
            font-size: 13px;
        }

        th,
        td {
            padding: 8px;
            border: 1px solid #ddd;
            text-align: left;
            white-space: nowrap;
            vertical-align: top;
        }

        th {
            background: #eee;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .actions {
            display: flex;
            gap: 6px;
            min-width: 210px;
        }

        .btn {
            border: 0;
            border-radius: 5px;
            cursor: pointer;
            color: #fff;
            padding: 7px 10px;
        }

        .btn-edit {
            background: #1976d2;
        }

        .btn-save {
            background: #2e7d32;
        }

        .btn-cancel {
            background: #757575;
        }

        .btn-delete {
            background: #c62828;
        }

        .btn:disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        .hidden {
            display: none;
        }

        td.is-editing {
            background: #fffde7;
            outline: 2px solid #fbc02d;
            outline-offset: -2px;
            min-width: 140px;
            white-space: pre-wrap;
        }

        .notice {
            padding: 10px 12px;
            margin-top: 15px;
            border-radius: 6px;
            background: #fff3cd;
            color: #664d03;
        }

        .hint {
            margin-top: 10px;
            color: #666;
            font-size: 12px;
        }

        .primary-key {
            background: #f3f7ff;
        }


        .pagination-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 18px;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 5px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-decoration: none;
            color: #333;
            background: #fff;
        }

        .pagination .active {
            background: #1976d2;
            border-color: #1976d2;
            color: #fff;
        }

        .pagination .disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        .pagination-info {
            color: #666;
            font-size: 12px;
        }


        .top-controls {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .heading-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 24px;
        }

        .heading-actions h3 {
            margin: 0;
        }

        .btn-export {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #00897b;
            text-decoration: none;
        }

        .query-panel {
            margin-top: 24px;
            padding: 18px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #fafafa;
        }

        .query-panel h3 {
            margin: 0 0 12px;
        }

        .query-textarea {
            width: 100%;
            min-height: 150px;
            box-sizing: border-box;
            padding: 12px;
            border: 1px solid #bbb;
            border-radius: 6px;
            resize: vertical;
            direction: ltr;
            text-align: left;
            font-family: Consolas, Monaco, monospace;
            font-size: 13px;
            line-height: 1.6;
            background: #fff;
        }

        .query-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        .btn-query {
            background: #6a1b9a;
        }

        .query-help {
            color: #666;
            font-size: 12px;
        }

        .query-success,
        .query-error {
            padding: 10px 12px;
            margin-top: 12px;
            border-radius: 6px;
            white-space: pre-wrap;
        }

        .query-success {
            background: #e8f5e9;
            color: #1b5e20;
        }

        .query-error {
            background: #ffebee;
            color: #b71c1c;
            direction: ltr;
            text-align: left;
        }

        .query-result-wrapper {
            margin-top: 12px;
            overflow-x: auto;
        }

        .query-result-wrapper table {
            margin-top: 0;
        }

    </style>
</head>

<body>

<div class="container">

    <h2>Database Browser</h2>

    <form class="top-controls" method="GET" action="{{ route('database-browser.index', $accessQuery) }}">
        <input type="hidden" name="{{ $accessKey }}" value="{{ $accessValue }}">

        <select name="table" required>

            <option value="">انتخاب جدول</option>

            @foreach($tables as $table)

                <option
                    value="{{ $table->table_name }}"
                    @selected(($selectedTable ?? '') === $table->table_name)
                >
                    {{ $table->table_name }}
                </option>

            @endforeach

        </select>

        <button type="submit">
            نمایش اطلاعات
        </button>

    </form>

    @if($allowQueryEditor)
    <div class="query-panel">
        <h3>اجرای مستقیم Query</h3>

        <form method="POST" action="{{ route('database-browser.query', $accessQuery) }}">
            @csrf

            @if(!empty($selectedTable))
                <input type="hidden" name="table" value="{{ $selectedTable }}">
            @endif

            <textarea
                name="sql"
                class="query-textarea"
                placeholder="SELECT TOP 100 * FROM dbo.YourTable ORDER BY id DESC"
                spellcheck="false"
            >{{ $querySql ?? '' }}</textarea>

            <div class="query-actions">
                <button type="submit" class="btn btn-query">اجرای Query</button>
                <span class="query-help">فقط SELECT / WITH مجاز است — حداکثر {{ $queryPreviewLimit }} ردیف برای Preview نمایش داده می‌شود.</span>
            </div>
        </form>

        @if(!empty($queryError))
            <div class="query-error">{{ $queryError }}</div>
        @endif

        @if(!is_null($queryRows ?? null))
            @if(!empty($queryMessage))
                <div class="query-success">{{ $queryMessage }}</div>
            @endif

            @if(count($queryRows))
                <div class="query-result-wrapper">
                    <table>
                        <thead>
                        <tr>
                            @foreach($queryColumns as $column)
                                <th>{{ $column }}</th>
                            @endforeach
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($queryRows as $queryRow)
                            <tr>
                                @foreach($queryColumns as $column)
                                    @php
                                        $queryValue = $queryRow[$column] ?? null;
                                    @endphp
                                    <td>
                                        @if(is_null($queryValue))
                                            <i>NULL</i>
                                        @else
                                            {{ Str::limit((string) $queryValue, 500) }}
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @endif
    </div>
    @endif


    @isset($rows)

        <div class="heading-actions">
            <h3>Table: {{ $selectedTable }}</h3>

            @if($allowExport)
                <a
                    class="btn btn-export"
                    href="{{ route('database-browser.export', array_merge($accessQuery, ['table' => $selectedTable])) }}"
                >
                    Export SQL
                </a>
            @endif
        </div>

        @if(empty($primaryKeys))
            <div class="notice">
                این جدول Primary Key ندارد؛ برای جلوگیری از ویرایش یا حذف چند رکورد به‌صورت اشتباه، عملیات Edit/Delete غیرفعال است.
            </div>
        @else
            <div class="hint">
                Primary Key: {{ implode(', ', $primaryKeys) }} — برای قرار دادن مقدار NULL، داخل سلول عبارت <b>__NULL__</b> را وارد کنید.
            </div>
        @endif

        <div class="table-wrapper">

            @include('database-browser::partials.pagination', ['rows' => $rows])

            <table>

                @if($rows->count())

                    @php
                        $columns = array_keys((array) $rows->first());
                    @endphp

                    <thead>
                    <tr>
                        <th>عملیات</th>

                        @foreach($columns as $column)

                            <th>
                                {{ $column }}
                                @if(in_array($column, $primaryKeys, true))
                                    🔑
                                @endif
                            </th>

                        @endforeach

                    </tr>
                    </thead>


                    <tbody>

                    @foreach($rows as $row)
                        @php
                            $rowArray = (array) $row;
                            $keyData = [];

                            foreach ($primaryKeys as $primaryKey) {
                                $keyData[$primaryKey] = $rowArray[$primaryKey] ?? null;
                            }
                        @endphp

                        @php
                            $keysJson = json_encode(
                                $keyData,
                                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE
                            );
                            $keysBase64 = base64_encode($keysJson === false ? '{}' : $keysJson);
                        @endphp

                        <tr class="db-row" data-keys="{{ $keysBase64 }}">
                            <td>
                                <div class="actions">
                                    <button
                                        type="button"
                                        class="btn btn-edit"
                                        onclick="editRow(this)"
                                        @disabled(empty($primaryKeys))
                                    >
                                        ویرایش
                                    </button>

                                    <button
                                        type="button"
                                        class="btn btn-save hidden"
                                        onclick="saveRow(this)"
                                    >
                                        ذخیره
                                    </button>

                                    <button
                                        type="button"
                                        class="btn btn-cancel hidden"
                                        onclick="cancelEdit(this)"
                                    >
                                        لغو
                                    </button>

                                    <button
                                        type="button"
                                        class="btn btn-delete"
                                        onclick="deleteRow(this)"
                                        @disabled(empty($primaryKeys))
                                    >
                                        حذف
                                    </button>
                                </div>

                            </td>

                            @foreach($rowArray as $column => $value)
                                @php
                                    $isPrimary = in_array($column, $primaryKeys, true);
                                    $isEditable = in_array($column, $editableColumns, true);
                                    $rawJson = json_encode(
                                        $value,
                                        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE
                                    );
                                    $rawBase64 = base64_encode($rawJson === false ? 'null' : $rawJson);
                                @endphp

                                <td
                                    class="data-cell {{ $isPrimary ? 'primary-key' : '' }}"
                                    data-column="{{ $column }}"
                                    data-editable="{{ $isEditable ? '1' : '0' }}"
                                    data-raw="{{ $rawBase64 }}"
                                >
                                    @if(is_null($value))

                                        <i>NULL</i>

                                    @elseif(is_string($value))

                                        {{ Str::limit($value, 200) }}

                                    @else

                                        {{ $value }}

                                    @endif
                                </td>

                            @endforeach

                        </tr>

                    @endforeach

                    </tbody>

                @else

                    <tr>
                        <td>جدول خالی است.</td>
                    </tr>

                @endif

            </table>

        </div>

        @include('database-browser::partials.pagination', ['rows' => $rows])

    @endisset

</div>

<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const selectedTable = @json($selectedTable ?? null);
    const updateUrl = @json(route('database-browser.update', $accessQuery, false));
    const deleteUrl = @json(route('database-browser.destroy', $accessQuery, false));

    function decodeRawValue(base64Value) {
        const binary = atob(base64Value);
        const bytes = Uint8Array.from(binary, char => char.charCodeAt(0));
        const json = new TextDecoder('utf-8').decode(bytes);
        return JSON.parse(json);
    }

    function getRow(button) {
        return button.closest('.db-row');
    }

    function getKeys(row) {
        return decodeRawValue(row.dataset.keys);
    }

    function editRow(button) {
        const row = getRow(button);

        row.querySelectorAll('.data-cell[data-editable="1"]').forEach(cell => {
            if (cell.dataset.originalHtml === undefined) {
                cell.dataset.originalHtml = cell.innerHTML;
            }

            const rawValue = decodeRawValue(cell.dataset.raw);
            cell.textContent = rawValue === null ? '' : String(rawValue);
            cell.contentEditable = 'true';
            cell.classList.add('is-editing');
        });

        row.querySelector('.btn-edit').classList.add('hidden');
        row.querySelector('.btn-delete').classList.add('hidden');
        row.querySelector('.btn-save').classList.remove('hidden');
        row.querySelector('.btn-cancel').classList.remove('hidden');
    }

    function cancelEdit(button) {
        const row = getRow(button);

        row.querySelectorAll('.data-cell[data-editable="1"]').forEach(cell => {
            cell.contentEditable = 'false';
            cell.classList.remove('is-editing');
            cell.innerHTML = cell.dataset.originalHtml;
        });

        row.querySelector('.btn-edit').classList.remove('hidden');
        row.querySelector('.btn-delete').classList.remove('hidden');
        row.querySelector('.btn-save').classList.add('hidden');
        row.querySelector('.btn-cancel').classList.add('hidden');
    }

    async function saveRow(button) {
        const row = getRow(button);
        const data = {};

        row.querySelectorAll('.data-cell[data-editable="1"]').forEach(cell => {
            const originalValue = decodeRawValue(cell.dataset.raw);
            const value = cell.innerText;

            if (value.trim() === '__NULL__') {
                data[cell.dataset.column] = null;
            } else if (originalValue === null && value === '') {
                data[cell.dataset.column] = null;
            } else {
                data[cell.dataset.column] = value;
            }
        });

        button.disabled = true;

        try {
            const response = await fetch(updateUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({
                    _token: csrfToken,
                    table: selectedTable,
                    keys: getKeys(row),
                    data: data,
                }),
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'خطا در ویرایش رکورد');
            }

            window.location.reload();
        } catch (error) {
            alert(error.message);
            button.disabled = false;
        }
    }

    async function deleteRow(button) {
        const row = getRow(button);

        if (!confirm('این رکورد حذف شود؟ این عملیات قابل بازگشت نیست.')) {
            return;
        }

        button.disabled = true;

        try {
            const response = await fetch(deleteUrl, {
                method: 'DELETE',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({
                    _token: csrfToken,
                    table: selectedTable,
                    keys: getKeys(row),
                }),
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'خطا در حذف رکورد');
            }

            row.remove();
        } catch (error) {
            alert(error.message);
            button.disabled = false;
        }
    }
</script>

</body>
</html>
