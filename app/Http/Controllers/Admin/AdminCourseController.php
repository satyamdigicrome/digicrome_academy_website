<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth; 

class AdminCourseController extends Controller
{
    private const ROLE_FIELDS = ['title', 'avg_salary', 'salary_range', 'experience', 'tag', 'description'];
    private const ELIGIBILITY_FIELDS = ['icon', 'title', 'description'];

    private const CAREER_RULES = [
        'career_roles' => 'nullable|array',
        'career_roles.*.title' => 'nullable|string|max:255',
        'career_roles.*.avg_salary' => 'nullable|string|max:100',
        'career_roles.*.salary_range' => 'nullable|string|max:100',
        'career_roles.*.experience' => 'nullable|string|max:100',
        'career_roles.*.tag' => 'nullable|string|max:50',
        'career_roles.*.description' => 'nullable|string|max:500',
        'eligibility' => 'nullable|array',
        'eligibility.*.icon' => 'nullable|string|max:50',
        'eligibility.*.title' => 'nullable|string|max:255',
        'eligibility.*.description' => 'nullable|string|max:500',
    ];

    private function applyCareerData(Course $course, Request $request): void
    {
        $course->career_roles = Course::cleanRows($request->input('career_roles'), self::ROLE_FIELDS, 'title');
        $course->eligibility = Course::cleanRows($request->input('eligibility'), self::ELIGIBILITY_FIELDS, 'title');
    }

    public function index()
    {
        $courses = Course::all(); 
        return view('admin.manage_courses.index', compact('courses'));
    }

    public function create()
    {
        $collections = Collection::all(); 
        return view('admin.manage_courses.create', compact('collections'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'collection_id' => 'required|exists:collections,id',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:courses',
            'aria_label' => 'nullable|string|max:255',
            'sku' => 'required|string|max:255',
            'tag_line' => 'nullable|string|max:255',
            'corporate' => 'required|boolean',
            'description' => 'required|string',
            'course_free' => 'required|boolean',
            'course_upcoming' => 'required|boolean',
            'course_online_payment' => 'required|string',
            'course_duration' => 'nullable|string|max:255',
            'price' => 'nullable|string',
            'dubai_price' => 'nullable|string',
            'us_price' => 'nullable|string',
            'singapore_price' => 'nullable|string',
            'discount' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'about' => 'nullable|string',
            'has_faqs' => 'required|boolean',
            'status' => 'required|boolean',
            'course_image' => 'required|image|mimes:webp|max:2048',
            'banner_image' => 'required|image|mimes:webp|max:2048',
        ] + self::CAREER_RULES);

        $imagePath = $request->file('banner_image')->store('courses', 'public');

        $imagePath2 = $request->file('course_image')->store('courses', 'public');

        $course = new Course();
        $course->collection_id = $request->collection_id;
        $course->name = $request->name;
        $course->slug = $request->slug;
        $course->aria_label = $request->aria_label;
        $course->sku = $request->sku;
        $course->tag_line = $request->tag_line;
        $course->corporate = $request->corporate;
        $course->description = $request->description;
        $course->course_free = $request->course_free;
        $course->course_upcoming = $request->course_upcoming;
        $course->course_online_payment = $request->course_online_payment;
        $course->course_duration = $request->course_duration;
        $course->price = $request->price;
        $course->dubai_price = $request->dubai_price;
        $course->us_price = $request->us_price;
        $course->singapore_price = $request->singapore_price;
        $course->discount = $request->discount;
        $course->meta_title = $request->meta_title;
        $course->meta_keywords = $request->meta_keywords;
        $course->meta_description = $request->meta_description;
        $course->about = $request->about;
        $course->has_faqs = $request->has_faqs;
        $course->status = $request->status;
        $course->user_id = Auth::id(); 
        $course->image = $imagePath2; 
        $course->banner_image = $imagePath; 
        $this->applyCareerData($course, $request);
        $course->created_at = now();
        $course->save();

        return redirect()->route('admin.manage_courses')->with('success', 'Course added successfully!');
    }

    public function edit($id)
    {
        $course = Course::findOrFail($id);
        $collections = Collection::all();
        return view('admin.manage_courses.edit', compact('course','collections')); 
    }

    public function update(Request $request,int $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
            'sku' => 'required|string|max:255',
            'aria_label' => 'nullable|string|max:255',
            'tag_line' => 'nullable|string|max:255',
            'corporate' => 'required|boolean',
            'description' => 'required|string',
            'course_free' => 'required|string',
            'course_upcoming' => 'required|boolean',
            'course_online_payment' => 'required|string',
            'course_duration' => 'nullable|string|max:255',
            'price' => 'nullable|string',
            'dubai_price' => 'nullable|string',
            'singapore_price' => 'nullable|string',
            'discount' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'about' => 'nullable|string',
            'has_faqs' => 'required|boolean',
            'status' => 'required|boolean',
            'collection_id' => 'required|exists:collections,id',
            'image' => 'nullable|image|mimes:webp|max:2048',
            'banner_image' => 'nullable|image|mimes:webp|max:2048',
            'browser' => 'nullable|mimes:pdf|max:5120', 
        ] + self::CAREER_RULES);
        $course = Course::findOrFail($id);
        $course->slug = $request->input('slug');
        $course->aria_label = $request->input('aria_label');
        $course->update($request->except('image', 'banner_image', 'career_roles', 'eligibility'));
        $this->applyCareerData($course, $request);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('courses', 'public');
            $course->image = $path;
        }
        
        if ($request->hasFile('banner_image')) {
            $bannerPath = $request->file('banner_image')->store('banner', 'public');
            $course->banner_image = $bannerPath;
        }
        if ($request->hasFile('browser')) {
            $browserPath = $request->file('browser')->store('browser_pdfs', 'public');
            $course->browser = $browserPath;
        }

        
        $course->save();

        return redirect()->route('admin.manage_courses')->with('success', 'Course updated successfully.');
    }

    public function destroy($id)
{
    $course = Course::findOrFail($id);
    $course->delete();

    return redirect()->route('admin.manage_courses')->with('success', 'FAQ deleted successfully.');
}



}
