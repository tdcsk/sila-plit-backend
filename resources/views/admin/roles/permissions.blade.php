@php
    use Orchid\Screen\Fields\Switcher;
@endphp

@push('scripts')
    <script type="application/javascript">
        var localRows = document.querySelectorAll('.hasSwitchers:not(.globalSwitchers)');
        var switcherGroups = document.querySelectorAll('.hasSwitchers');
        var globalSwitchers = document.querySelectorAll('.globalSwitchers td input');

        var noPermSwitchers = document.querySelectorAll('input.no-perm:not(.global)');
        var viewPermSwitchers = document.querySelectorAll('input.view-perm:not(.global)');
        var editPermSwitchers = document.querySelectorAll('input.edit-perm:not(.global)');

        var switcherClickEvent = function () {
            const row = this.closest('tr');

            const none = row.querySelector('.no-perm');
            const view = row.querySelector('.view-perm');
            const edit = row.querySelector('.edit-perm');

            if (this.classList.contains('no-perm') && this.checked) {
                if (view) view.checked = false;
                if (edit) edit.checked = false;
            }

            if (this.classList.contains('edit-perm') && this.checked) {
                if (view) view.checked = true;
                if (none) none.checked = false;
            }

            if (this.classList.contains('view-perm') && this.checked) {
                if (none) none.checked = false;
            }

            if (this.classList.contains('view-perm') && !this.checked) {
                if (edit) edit.checked = false;
            }

            checkGlobalSwitchers();
        };
        var globalSwitcherClickEvent = function () {
            const isNone = this.classList.contains('no-perm');
            const isView = this.classList.contains('view-perm');
            const isEdit = this.classList.contains('edit-perm');

            switcherGroups.forEach(function (row) {
                const none = row.querySelector('.no-perm');
                const view = row.querySelector('.view-perm');
                const edit = row.querySelector('.edit-perm');

                if (!none || !view || !edit) return;

                if (isNone) {
                    none.checked = true;
                    view.checked = false;
                    edit.checked = false;
                }

                if (isView) {
                    edit.checked = false;
                    view.checked = true;
                    none.checked = false;
                }

                if (isEdit) {
                    edit.checked = true;
                    view.checked = true;
                    none.checked = false;
                }
            });

            checkGlobalSwitchers();
        };

        checkGlobalSwitchers();

        switcherGroups.forEach(function (switcherGroup) {
            let switchers = switcherGroup.querySelectorAll('td input');
            switchers.forEach(el => el.addEventListener('click', switcherClickEvent));
        });
        globalSwitchers.forEach(el => el.addEventListener('click', globalSwitcherClickEvent));

        function checkGlobalSwitchers() {
            const globalNone = document.querySelector('.globalSwitchers .no-perm');
            const globalView = document.querySelector('.globalSwitchers .view-perm');
            const globalEdit = document.querySelector('.globalSwitchers .edit-perm');

            let allNone = true;
            let allView = true;
            let allEdit = true;

            localRows.forEach(function (row) {
                const none = row.querySelector('.no-perm');
                const view = row.querySelector('.view-perm');
                const edit = row.querySelector('.edit-perm');

                if (!none || !view || !edit) return;

                if (!none.checked) allNone = false;
                if (!view.checked) allView = false;
                if (!edit.checked) allEdit = false;
            });

            globalNone.checked = false;
            globalView.checked = false;
            globalEdit.checked = false;

            if (allNone) globalNone.checked = true;
            if (allView) globalView.checked = true;
            if (allEdit) globalEdit.checked = true;
        }
    </script>
@endpush

<h1 class="m-0 fw-light h3 text-black p-4">{{__('platform.permissions.screens_access')}}</h1>

<div class="bg-white rounded shadow-sm p-4 py-4 d-flex flex-column">
    <div class="form-group">
        <table class="table table-sm">
            <thead>
            <tr>
                <th>Раздел/Подраздел</th>
                <th>Нет доступа</th>
                <th>{{__('platform.permissions.view')}}</th>
                <th>{{__('platform.permissions.edit')}}</th>
            </tr>
            </thead>
            <tbody>
            <tr class="hasSwitchers globalSwitchers">
                <td class="py-1">{{__('platform.permissions.all_sections')}}</td>
                <td class="py-1">{{Switcher::make()->class('form-check-input no-perm global')}}</td>
                <td class="py-1">{{Switcher::make()->class('form-check-input view-perm global')}}</td>
                <td class="py-1">{{Switcher::make()->class('form-check-input edit-perm global')}}</td>
            </tr>
            @foreach($menu as $name => $item)
                @if(isset($item['route']))
                    @php
                        $radioName = "permissions[{$item['route']}]";

                        $permissions = collect($permission->get($item['route']))->keyBy('slug');
                        $viewPermission = $permissions->get($item['route'].'.view');
                        $editPermission = $permissions->get($item['route'].'.edit');

                        $none = !$viewPermission['active'] && !$editPermission['active'];
                    @endphp
                    <tr class="hasSwitchers">
                        <td class="py-1"><b>{{__($name)}}</b></td>
                        <td class="py-1">{{
                            Switcher::make($radioName.'[none]')
                                ->sendTrueOrFalse()
                                ->value($none)
                                ->class('form-check-input no-perm')
                        }}</td>
                        <td class="py-1">{{
                            Switcher::make($radioName.'[view]')
                                ->sendTrueOrFalse()
                                ->value($viewPermission['active'])
                                ->class('form-check-input view-perm')
                        }}</td>
                        <td class="py-1">{{
                            Switcher::make($radioName.'[edit]')
                                ->sendTrueOrFalse()
                                ->value($editPermission['active'])
                                ->class('form-check-input edit-perm')
                            }}</td>
                    </tr>
                @else
                    <tr>
                        <td><b>{{__($name)}}</b></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                @endif
                @foreach($item['list'] as $screenName => $screen)
                    @php
                        $route = $screen['route'];
                        $radioName = "permissions[{$route}]";

                        $viewKey = $route . '.view';
                        $editKey = $route . '.edit';

                        $viewPermission = (bool) optional($permission)[$viewKey] ?? false;
                        $editPermission = (bool) optional($permission)[$editKey] ?? false;

                        $none = !$viewPermission && !$editPermission;
                    @endphp

                    <tr class="hasSwitchers">
                        <td class="py-1">&nbsp;&nbsp;&nbsp;&nbsp;{{ __($screenName) }}</td>

                        <td class="py-1">
                            {{
                                Switcher::make($radioName.'[none]')
                                    ->sendTrueOrFalse()
                                    ->value($none)
                                    ->class('form-check-input no-perm')
                            }}
                        </td>

                        <td class="py-1">
                            {{
                                Switcher::make($radioName.'[view]')
                                    ->sendTrueOrFalse()
                                    ->value($viewPermission)
                                    ->class('form-check-input view-perm')
                            }}
                        </td>

                        <td class="py-1">
                            {{
                                Switcher::make($radioName.'[edit]')
                                    ->sendTrueOrFalse()
                                    ->value($editPermission)
                                    ->class('form-check-input edit-perm')
                            }}
                        </td>
                    </tr>
                @endforeach
            @endforeach
            </tbody>
        </table>
    </div>
</div>

