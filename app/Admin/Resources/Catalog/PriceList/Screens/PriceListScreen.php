<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\PriceList\Screens;

use App\Domain\Catalog\Models\PriceList;
use App\Domain\Catalog\Enums\PriceListStatus;
use App\Domain\Catalog\Services\Price\PriceImportService;
use App\Admin\Resources\Catalog\PriceList\Layouts\PriceListTableLayout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Orchid\Attachment\Models\Attachment;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Screen;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Upload;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

final class PriceListScreen extends Screen
{
    public function permission(): iterable
    {
        return ['platform.catalog.price-lists.view'];
    }

    public function query(): array
    {
        return [
            'price_lists' => PriceList::query()
                ->filters()
                ->latest()
                ->paginate(20),
        ];
    }

    public function name(): ?string
    {
        return __('platform.catalog.price_lists.title');
    }

    public function commandBar(): array
    {
        /** @var Admin $admin */
        $admin = Auth::guard('admin')->user();
        $canEdit = (bool) $admin?->hasAccess('platform.catalog.price-lists.edit');

        return [
            Button::make(__('platform.catalog.price_lists.actions.download_csv'))
                ->icon('bs.filetype-csv')
                ->method('downloadCsv')
                ->rawClick()
                ->canSee($canEdit),

            Button::make(__('platform.catalog.price_lists.actions.download_xlsx'))
                ->icon('bs.file-earmark-excel')
                ->method('downloadXlsx')
                ->rawClick()
                ->canSee($canEdit),

            ModalToggle::make(__('platform.catalog.price_lists.actions.upload'))
                ->icon('bs.upload')
                ->modal('uploadPriceListModal')
                ->method('upload')
                ->canSee($canEdit),
        ];
    }

    public function layout(): array
    {
        return [
            PriceListTableLayout::class,

            Layout::modal('uploadPriceListModal', [
                Layout::rows([
                    Input::make('title')
                        ->required()
                        ->title(__('platform.catalog.price_lists.fields.title')),
                    Upload::make('file')
                        ->required()
                        ->acceptedFiles('.csv,.xlsx'),
                ]),
            ])
                ->title(__('platform.catalog.price_lists.modals.upload'))
                ->method('upload'),
        ];
    }

    public function downloadCsv()
    {
        return $this->downloadTemplate('csv');
    }

    public function downloadXlsx()
    {
        return $this->downloadTemplate('xlsx');
    }

    private function downloadTemplate(string $format)
    {
        abort_unless(in_array($format, ['csv', 'xlsx'], true), 404);

        $path = "price-template/template.{$format}";

        if (!Storage::disk('local')->exists($path)) {
            Toast::error(__('platform.catalog.price_lists.toasts.template_not_ready'));
            return back();
        }

        return response()->download(
            storage_path('app/' . $path),
            "price-template.{$format}"
        );
    }

    public function download(Request $request)
    {
        $priceList = PriceList::findOrFail(
            (int)$request->get('price_list_id')
        );

        return response()->download(
            $priceList->file_path,
            basename($priceList->file_path)
        );
    }

    public function upload(Request $request, PriceImportService $importService): void
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'file' => ['required']
        ]);

        $attachmentId = $this->extractAttachmentId($data['file']);

        /** @var Attachment $attachment */
        $attachment = Attachment::query()->findOrFail($attachmentId);

        $disk = (string)($attachment->disk ?: 'public');

        $relativePath = rtrim((string)$attachment->path, '/')
            . '/'
            . (string)$attachment->name
            . '.'
            . (string)$attachment->extension;

        if (!Storage::disk($disk)->exists($relativePath)) {
            Toast::error(__('platform.catalog.price_lists.toasts.file_not_found'));
            return;
        }

        $absolutePath = Storage::disk($disk)->path($relativePath);

        $priceList = PriceList::query()->create([
            'title' => $data['title'],
            'file_path' => $absolutePath,
            'status' => PriceListStatus::DRAFT,
        ]);

        dispatch(function () use ($priceList, $importService) {
            $importService->import($priceList->id);
        })->onQueue('imports');

        Toast::info(__('platform.catalog.price_lists.toasts.processing'));
    }

    private function extractAttachmentId(mixed $fileField): int
    {
        if (is_array($fileField)) {
            $first = $fileField[0] ?? null;
            return (int)$first;
        }

        return (int)$fileField;
    }
}
