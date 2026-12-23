<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Support\AdminResources;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/** Lists and edits every content type described in AdminResources. */
class ContentController extends Controller
{
    public function index(string $type): View
    {
        $resource = AdminResources::find($type);

        return view('admin.content.index', [
            'type' => $type,
            'resource' => $resource,
            'items' => $resource['model']::ordered()->when($type === 'lessons', fn ($q) => $q->with('course'))->paginate(30),
        ]);
    }

    public function create(string $type): View
    {
        $resource = AdminResources::find($type);
        $item = new $resource['model'](['position' => (int) $resource['model']::max('position') + 1]);

        return view('admin.content.form', compact('type', 'resource', 'item'));
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        $resource = AdminResources::find($type);
        $resource['model']::create($this->data($request, $resource));

        return redirect()->route('admin.content.index', $type)->with('success', 'تمت الإضافة.');
    }

    public function edit(string $type, int $id): View
    {
        $resource = AdminResources::find($type);
        $item = $resource['model']::findOrFail($id);

        return view('admin.content.form', compact('type', 'resource', 'item'));
    }

    public function update(Request $request, string $type, int $id): RedirectResponse
    {
        $resource = AdminResources::find($type);
        $item = $resource['model']::findOrFail($id);
        $data = $this->data($request, $resource);
        $oldImage = isset($data['image']) ? $item->image : null;

        $item->update($data);
        $this->deleteImage($oldImage);

        return redirect()->route('admin.content.index', $type)->with('success', 'حُفظ التعديل.');
    }

    public function destroy(string $type, int $id): RedirectResponse
    {
        /** @var Model $item */
        $item = AdminResources::find($type)['model']::findOrFail($id);

        if ($item instanceof Course && $item->enrollments()->exists()) {
            return back()->with('error', 'في هذه الدورة طلاب، فلا يمكن حذفها. أخفِها من الموقع بدلًا من ذلك.');
        }

        $item->delete();
        $this->deleteImage($item->image ?? null);

        return redirect()->route('admin.content.index', $type)->with('success', 'تم الحذف.');
    }

    private function data(Request $request, array $resource): array
    {
        $fields = $resource['fields'];
        $data = $request->validate(array_map(fn ($f) => $f[2], $fields), [], array_map(fn ($f) => $f[0], $fields));

        foreach ($fields as $name => $field) {
            if ($field[1] === 'bool') {
                $data[$name] = $request->boolean($name);
            } elseif ($field[1] === 'tags') {
                $data[$name] = array_values(array_filter(array_map('trim', preg_split('/[,،]/u', $data[$name] ?? ''))));
            } elseif ($field[1] === 'image') {
                unset($data[$name]);
                if ($request->hasFile($name)) {
                    $data[$name] = $request->file($name)->store('', 'uploads');
                }
            }
        }

        return $data;
    }

    private function deleteImage(?string $image): void
    {
        if ($image) {
            Storage::disk('uploads')->delete($image);
        }
    }
}
