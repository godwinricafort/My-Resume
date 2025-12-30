<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profile;
use App\Models\Education;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class ResumeController extends Controller
{
    // Helper to get all data
    private function getData() {
        return [
            'profile' => Profile::first(),
            'educations' => Education::orderBy('start_date', 'desc')->get(),
            'projects' => Project::orderBy('created_at', 'desc')->get(),
            'skills' => Skill::all(),
        ];
    }

    public function index() {
        return view('resume-public', $this->getData());
    }

    public function edit() {
        return view('resume-edit', $this->getData());
    }

    // --- MAIN UPDATE FUNCTION ---
    public function update(Request $request) {
        // 1. Update Profile
        $profile = Profile::first();
        $profile->update($request->only(['name', 'email', 'about_me']));
        
        // Handle Photo Upload
        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('images', 'public');
            $profile->update(['profile_picture' => 'storage/' . $path]);
        }

        // 2. Update Existing Skills (Loop through the array from the form)
        if ($request->has('skills')) {
            foreach ($request->skills as $id => $data) {
                Skill::find($id)->update($data);
            }
        }

        // 3. Update Existing Projects
        if ($request->has('projects')) {
            foreach ($request->projects as $id => $data) {
                Project::find($id)->update($data);
            }
        }

        // 4. Update Existing Education
        if ($request->has('educations')) {
            foreach ($request->educations as $id => $data) {
                Education::find($id)->update($data);
            }
        }

        // NEW LOGIC (Copy this):
        // 1. Log the user out
        Auth::guard('web')->logout();

        // 2. Invalidate the session (Security best practice)
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // 3. Redirect to Splash Page
        return redirect('/');
    }

    // --- SKILL ACTIONS ---
    public function addSkill() {
        Skill::create(['name' => 'New Skill', 'category' => 'General']);
        return redirect()->back();
    }

    public function deleteSkill(Skill $skill) {
        $skill->delete();
        return redirect()->back();
    }

    // --- PROJECT ACTIONS ---
    public function addProject() {
        Project::create([
            'title' => 'New Project', 
            'description' => 'Project description...',
            'tech_stack' => 'PHP, Laravel'
        ]);
        return redirect()->back();
    }

    public function deleteProject(Project $project) {
        $project->delete();
        return redirect()->back();
    }

    // --- EDUCATION ACTIONS ---
    public function addEducation() {
        Education::create([
            'school' => 'New University', 
            'degree' => 'Degree Name',
            'start_date' => date('Y-m-d'), // Defaults to today
            'end_date' => null,
            'description' => 'Academic achievements...'
        ]);
        return redirect()->back();
    }

    public function deleteEducation(Education $education) {
        $education->delete();
        return redirect()->back();
    }

    // --- PDF ---
    public function downloadPdf() {
        $pdf = Pdf::loadView('resume-pdf', $this->getData());
        $pdf->setOption(['isRemoteEnabled' => true]);
        return $pdf->download('Resume.pdf');
    }
}