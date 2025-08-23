<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Seo;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class SeoController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        // Lấy danh sách SEO với phân trang
        $seos = Seo::orderBy('id', 'desc')->paginate(10);

        // Trả dữ liệu sang view
        return view('admin.admintong.seo.allseo', compact('seos', 'user'));
    }
    public function create()
    {
        $user = Auth::user();

        return view('admin.admintong.seo.addseo', compact('user'));
    }
    public function searchSeo(Request $request)
    {
        $keyword = $request->input('keyword');
        $query = Seo::orderBy('id', 'desc');
        if (!empty($keyword)) {
            $query->where('page', 'LIKE', "%$keyword%");
        }
        // Dùng phân trang giống trang chính
        $seos = $query->paginate(10); // hoặc số bản ghi bạn muốn

        // Render lại view locseo với biến $seos là paginator
        $html = view('admin.admintong.seo.locseo', compact('seos'))->render();

        // Render lại phần phân trang (nếu muốn AJAX luôn cả phân trang)
        $pagination = $seos->links()->render();

        return response()->json([
            'html' => $html,
            'pagination' => $pagination,
        ]);
    }


    public function store(Request $request)
    {
        try {
            // Validate
            $request->validate([
                'page' => 'required|string|max:255|unique:tbl_seo,page',
                'meta_title' => 'required|string|max:255',
                'meta_description' => 'required|string|max:500',
                'meta_keywords' => 'required|string|max:500',
                'og_title' => 'required|string|max:255',
                'og_description' => 'required|string|max:500',
                'og_url' => 'required|url|max:500',
                'og_type' => 'required|string|max:100',
                'og_site_name' => 'required|string|max:255',
                'twitter_card' => 'required|string|max:100',
                'twitter_title' => 'required|string|max:255',
                'twitter_description' => 'required|string|max:500',
                'author' => 'required|string|max:255',
                'canonical' => 'required|url|max:500',
                'theme_color' => 'required|string|max:50',
                'scheme' => 'nullable|string|max:255',
                'scheme1' => 'nullable|string|max:255',
                'scheme2' => 'nullable|string|max:255',
                'scheme3' => 'nullable|string|max:255',
                'og_image' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
                'twitter_image' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
            ], [
                'page.required' => 'Page là bắt buộc!',
                'page.unique' => 'Page này đã tồn tại!',
                'og_url.url' => 'OG URL phải đúng định dạng!',
                'canonical.url' => 'Canonical phải đúng định dạng!',
                'og_image.image' => 'OG Image phải là hình ảnh!',
                'og_image.mimes' => 'OG Image chỉ chấp nhận JPG, PNG, GIF!',
                'og_image.max' => 'OG Image không vượt quá 2MB!',
                'twitter_image.image' => 'Twitter Image phải là hình ảnh!',
                'twitter_image.mimes' => 'Twitter Image chỉ chấp nhận JPG, PNG, GIF!',
                'twitter_image.max' => 'Twitter Image không vượt quá 2MB!',
            ]);

            // Upload ảnh nếu có
            $ogImagePath = $request->hasFile('og_image') ? $request->file('og_image')->store('OG_image', 'public') : null;
            $twitterImagePath = $request->hasFile('twitter_image') ? $request->file('twitter_image')->store('Twitter_image', 'public') : null;

            // Tạo bản ghi mới
            $seo = Seo::create([
                'page' => trim($request->page),
                'meta_title' => trim($request->meta_title),
                'meta_description' => trim($request->meta_description),
                'meta_keywords' => trim($request->meta_keywords),
                'og_title' => trim($request->og_title),
                'og_description' => trim($request->og_description),
                'og_url' => trim($request->og_url),
                'og_type' => trim($request->og_type),
                'og_site_name' => trim($request->og_site_name),
                'twitter_card' => trim($request->twitter_card),
                'twitter_title' => trim($request->twitter_title),
                'twitter_description' => trim($request->twitter_description),
                'author' => trim($request->author),
                'canonical' => trim($request->canonical),
                'theme_color' => trim($request->theme_color),
                'scheme' => $request->scheme ?? null,
                'scheme1' => $request->scheme1 ?? null,
                'scheme2' => $request->scheme2 ?? null,
                'scheme3' => $request->scheme3 ?? null,
                'og_image' => $ogImagePath,
                'twitter_image' => $twitterImagePath,
            ]);

            return redirect()->route('admin.seo')
                ->with('success', 'Tạo SEO cho "' . $seo->page . '" thành công!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Có lỗi xảy ra khi lưu SEO! ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit($id)
    {
        try {
            $user = Auth::user();
            // Tìm SEO theo ID sử dụng Model
            $seo = Seo::find($id);

            if (!$seo) {
                return redirect()->route('admin.seo')
                    ->with('error', 'Không tìm thấy SEO cần sửa!');
            }

            return view('admin.admintong.seo.editseo', compact('seo', 'user'));
        } catch (\Exception $e) {
            return redirect()->route('admin.seo')
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            // Tìm SEO theo ID
            $seo = Seo::find($id);

            if (!$seo) {
                return redirect()->route('admin.seo')
                    ->with('error', 'Không tìm thấy SEO cần cập nhật!');
            }

            // Validation rules
            $validator = Validator::make($request->all(), [
                'page' => 'required|string|max:255|unique:tbl_seo,page,' . $id,
                'author' => 'required|string|max:255',
                'meta_title' => 'required|string|max:500',
                'meta_description' => 'required|string|max:1000',
                'meta_keywords' => 'required|string|max:1000',
                'og_title' => 'required|string|max:500',
                'og_type' => 'required|string|max:100',
                'og_description' => 'required|string|max:1000',
                'og_url' => 'required|url|max:500',
                'og_site_name' => 'required|string|max:255',
                'twitter_card' => 'required|string|max:100',
                'twitter_title' => 'required|string|max:500',
                'twitter_description' => 'required|string|max:1000',
                'canonical' => 'required|url|max:500',
                'theme_color' => 'required|string|max:50',
                'scheme' => 'nullable|string',
                'scheme1' => 'nullable|string',
                'scheme2' => 'nullable|string',
                'scheme3' => 'nullable|string',
                'og_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'twitter_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ], [
                // Validation messages
                'page.required' => 'Tên page là bắt buộc',
                'page.unique' => 'Tên page đã tồn tại',
                'page.max' => 'Tên page không được vượt quá 255 ký tự',
                'author.required' => 'Tên tác giả là bắt buộc',
                'author.max' => 'Tên tác giả không được vượt quá 255 ký tự',
                'meta_title.required' => 'Meta title là bắt buộc',
                'meta_title.max' => 'Meta title không được vượt quá 500 ký tự',
                'meta_description.required' => 'Meta description là bắt buộc',
                'meta_description.max' => 'Meta description không được vượt quá 1000 ký tự',
                'meta_keywords.required' => 'Meta keywords là bắt buộc',
                'meta_keywords.max' => 'Meta keywords không được vượt quá 1000 ký tự',
                'og_title.required' => 'OG title là bắt buộc',
                'og_title.max' => 'OG title không được vượt quá 500 ký tự',
                'og_type.required' => 'OG type là bắt buộc',
                'og_type.max' => 'OG type không được vượt quá 100 ký tự',
                'og_description.required' => 'OG description là bắt buộc',
                'og_description.max' => 'OG description không được vượt quá 1000 ký tự',
                'og_url.required' => 'OG URL là bắt buộc',
                'og_url.url' => 'OG URL không đúng định dạng',
                'og_url.max' => 'OG URL không được vượt quá 500 ký tự',
                'og_site_name.required' => 'OG site name là bắt buộc',
                'og_site_name.max' => 'OG site name không được vượt quá 255 ký tự',
                'twitter_card.required' => 'Twitter card là bắt buộc',
                'twitter_card.max' => 'Twitter card không được vượt quá 100 ký tự',
                'twitter_title.required' => 'Twitter title là bắt buộc',
                'twitter_title.max' => 'Twitter title không được vượt quá 500 ký tự',
                'twitter_description.required' => 'Twitter description là bắt buộc',
                'twitter_description.max' => 'Twitter description không được vượt quá 1000 ký tự',
                'canonical.required' => 'Canonical URL là bắt buộc',
                'canonical.url' => 'Canonical URL không đúng định dạng',
                'canonical.max' => 'Canonical URL không được vượt quá 500 ký tự',
                'theme_color.required' => 'Theme color là bắt buộc',
                'theme_color.max' => 'Theme color không được vượt quá 50 ký tự',
                'og_image.image' => 'OG image phải là file hình ảnh',
                'og_image.mimes' => 'OG image chỉ chấp nhận định dạng: jpeg, png, jpg, gif, webp',
                'og_image.max' => 'OG image không được vượt quá 2MB',
                'twitter_image.image' => 'Twitter image phải là file hình ảnh',
                'twitter_image.mimes' => 'Twitter image chỉ chấp nhận định dạng: jpeg, png, jpg, gif, webp',
                'twitter_image.max' => 'Twitter image không được vượt quá 2MB',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput()
                    ->with('error', 'Vui lòng kiểm tra lại thông tin!');
            }

            // Chuẩn bị dữ liệu cập nhật (chỉ các field được phép)
            $updateData = $request->only([
                'page',
                'author',
                'meta_title',
                'meta_description',
                'meta_keywords',
                'og_title',
                'og_type',
                'og_description',
                'og_url',
                'og_site_name',
                'twitter_card',
                'twitter_title',
                'twitter_description',
                'canonical',
                'theme_color',
                'scheme',
                'scheme1',
                'scheme2',
                'scheme3'
            ]);

            // Xử lý upload OG Image
            if ($request->hasFile('og_image')) {
                $ogImagePath = $this->handleImageUpload(
                    $request->file('og_image'),
                    'OG_image',
                    $seo->og_image // Ảnh cũ để xóa
                );

                if ($ogImagePath) {
                    $updateData['og_image'] = $ogImagePath;
                    Log::info("OG Image uploaded successfully: {$ogImagePath}");
                } else {
                    return redirect()->back()
                        ->with('error', 'Có lỗi khi upload OG Image!')
                        ->withInput();
                }
            }

            // Xử lý upload Twitter Image
            if ($request->hasFile('twitter_image')) {
                $twitterImagePath = $this->handleImageUpload(
                    $request->file('twitter_image'),
                    'Twitter_image',
                    $seo->twitter_image // Ảnh cũ để xóa
                );

                if ($twitterImagePath) {
                    $updateData['twitter_image'] = $twitterImagePath;
                    Log::info("Twitter Image uploaded successfully: {$twitterImagePath}");
                } else {
                    return redirect()->back()
                        ->with('error', 'Có lỗi khi upload Twitter Image!')
                        ->withInput();
                }
            }

            // Cập nhật SEO sử dụng Model
            $updated = $seo->update($updateData);

            if ($updated) {
                Log::info("SEO updated successfully for ID: {$id}", [
                    'page' => $updateData['page'],
                    'updated_fields' => array_keys($updateData)
                ]);

                return redirect()->route('admin.seo')
                    ->with('success', "Cập nhật SEO cho trang '{$updateData['page']}' thành công!");
            } else {
                return redirect()->back()
                    ->with('error', 'Không có thay đổi nào được thực hiện!')
                    ->withInput();
            }
        } catch (\Exception $e) {
            Log::error("Error updating SEO ID {$id}: " . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->with('error', 'Có lỗi xảy ra khi cập nhật: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Xử lý upload ảnh với tính năng xóa ảnh cũ
     * 
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $directory
     * @param string|null $oldImagePath
     * @return string|null
     */
    private function handleImageUpload($file, $directory, $oldImagePath = null)
    {
        try {
            // Tạo tên file unique
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $fullPath = $directory . '/' . $fileName;

            // Upload ảnh mới
            $uploadedPath = $file->storeAs($directory, $fileName, 'public');

            if ($uploadedPath) {
                // Xóa ảnh cũ nếu có và upload thành công
                if ($oldImagePath && Storage::disk('public')->exists($oldImagePath)) {
                    $deleted = Storage::disk('public')->delete($oldImagePath);
                    if ($deleted) {
                        Log::info("Old image deleted successfully: {$oldImagePath}");
                    } else {
                        Log::warning("Failed to delete old image: {$oldImagePath}");
                    }
                }

                return $uploadedPath;
            }

            return null;
        } catch (\Exception $e) {
            Log::error("Error uploading image: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Xóa ảnh khỏi storage (helper method)
     * 
     * @param string $imagePath
     * @return bool
     */
    private function deleteImage($imagePath)
    {
        try {
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                return Storage::disk('public')->delete($imagePath);
            }
            return true;
        } catch (\Exception $e) {
            Log::error("Error deleting image {$imagePath}: " . $e->getMessage());
            return false;
        }
    }


    public function destroy($id)
    {
        try {
            $seo = Seo::find($id);

            if (!$seo) {
                return redirect()->route('admin.seo')
                    ->with('error', 'Không tìm thấy SEO cần xóa!');
            }

            // Xóa ảnh trên storage nếu tồn tại
            if ($seo->og_image && Storage::disk('public')->exists($seo->og_image)) {
                Storage::disk('public')->delete($seo->og_image);
            }

            if ($seo->twitter_image && Storage::disk('public')->exists($seo->twitter_image)) {
                Storage::disk('public')->delete($seo->twitter_image);
            }

            // Xóa bản ghi SEO
            $deleted = $seo->delete();

            if ($deleted) {
                Log::info("SEO deleted successfully: ID {$id}, Page: {$seo->page}");

                return redirect()->route('admin.seo')
                    ->with('success', "Xóa SEO cho trang '{$seo->page}' thành công!");
            } else {
                return redirect()->route('admin.seo')
                    ->with('error', 'Không thể xóa SEO!');
            }
        } catch (\Exception $e) {
            Log::error("Error deleting SEO ID {$id}: " . $e->getMessage());

            return redirect()->route('admin.seo')
                ->with('error', 'Có lỗi xảy ra khi xóa: ' . $e->getMessage());
        }
    }
}
