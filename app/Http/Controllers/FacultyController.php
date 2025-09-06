<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FacultyController extends Controller {

    public function classlist(Request $req) {
        $result['result'] = DB::table('department')->get();

        return response()->view('classlist', $result);
    }

    public function classupdate(Request $req) {
        extract($req->post());
        $data = [
            'class' => $class
        ];
        $result = DB::table('department')
                ->where('id', $id)
                ->update($data);
        if ($result) {
            return redirect('/classlist');
        }
    }

    public function classedit($id) {
        $result['result'] = DB::table('department')
                ->where('id', $id)
                ->get();
        return view('classedit', $result);
    }

    public function classdelete($id) {

        DB::table('department')->where('id', $id)->delete();
        return redirect('/classlist');
    }

    public function classinsert(Request $req) {
        $class = $req->input('class');
        $shortname = $req->input('shortname');
        if ($shortname) {
            $data = [
                'class' => $class,
                'shortname' => $shortname
            ];
        } else {
            $data = [
                'class' => $class
            ];
        }

        $result = DB::table('department')->insert($data);
        if ($result) {
            return redirect('/classadd');
        } else {
            echo 'not insert';
        }
    }

    public function teacherdelete($id) {


        // Delete from table2 first (child/dependent table)
        // Delete from table1 next (parent table)
        DB::table('teacher_subject_assignment')->where('teacher_id', $id)->delete();
        DB::table('teacher')->where('id', $id)->delete();
        return redirect('/teacherlist');
    }

    public function teacherlist() {

        $result['result'] = DB::table('teacher_subject_assignment as tsa')
                ->join('teacher as t', 'tsa.teacher_id', '=', 't.id')
                ->join('subject as s', 'subject_id', '=', 's.id')
                ->select('t.id', 't.name', 't.email', 't.phone', 't.gender', 't.dob', 't.joindate', 't.qualification', 't.specialization', 't.experience', 't.address', DB::raw("GROUP_CONCAT(s.subject_name SEPARATOR ', ') AS subjects"))
                ->groupBy('t.id', 't.name', 't.email', 't.phone', 't.gender', 't.dob', 't.joindate', 't.qualification', 't.specialization', 't.experience', 't.address')
                ->get();
        //dd($result);
        return view('teacherlist', $result);
    }

    public function teacherinsert(Request $request){
        $exists = DB::table('teacher')
                ->where('name', $request->full_name)
                ->where('email', $request->email)
                ->exists();

        if ($exists) {
            return redirect()->back()
                            ->withInput()
                            ->withErrors(['email' => 'A teacher with this name and email already exists.']);
        }

        // Insert teacher details
        $data = [
            'name' => $request->full_name,
            'email' => $request->email,
            'phone' => $request->phone_number,
            'gender' => $request->gender,
            'dob' => $request->date_of_birth,
            'joindate' => $request->joining_date,
            'qualification' => $request->qualification,
            'specialization' => $request->specialization,
            'experience' => $request->experience_years,
            'address' => $request->address,
        ];

        $teacher_id = DB::table('teacher')->insertGetId($data);

        // Insert teacher subject assignments
        if (!empty($teacher_id)) {
            $subject_ids = $request->subject_ids;
            $class_ids = $request->class_ids;
            $shortname_ids = $request->shotname;
            $sections = $request->sections;

            for ($i = 0; $i < count($subject_ids); $i++) {
                $class_id = (int) $class_ids[$i];
                $shortname_id = $class_id > 10 ? $shortname_ids[$i] : null; // ✅ set null if class ≤ 10

                $assignmentData = [
                    'teacher_id' => $teacher_id,
                    'subject_id' => $subject_ids[$i],
                    'class_id' => $class_id,
                    'shortname_id' => $shortname_id,
                    'section' => $sections[$i],
                ];

                DB::table('teacher_subject_assignment')->insert($assignmentData);
            }
        }

        return redirect('/teacheradd')->with('success', 'Teacher registered successfully!');
    }

    public function create() {
        // Load all subjects
        $subjects = DB::table('subject')->get();

        $classes = DB::table('department')
                ->select(DB::raw('MIN(id) as id'), 'class')
                ->whereNotNull('class')
                ->where('class', '!=', '')
                ->groupBy('class')
                ->orderByRaw('CAST(class AS UNSIGNED) ASC') //  numeric sort
                ->get();

        // Get distinct shortnames with their IDs
        $shortnames = DB::table('department')
                ->select(DB::raw('MIN(id) as id'), 'shortname')
                ->whereNotNull('shortname')
                ->where('shortname', '!=', '')
                ->groupBy('shortname')
                ->get();

        return view('teacheradd', compact('subjects', 'classes', 'shortnames'));
    }

    public function subjectupdate(Request $req) {
        extract($req->post());
        $data = [
            'subject_name' => $subject_name
        ];
        $result = DB::table('subject')
                ->where('id', $id)
                ->update($data);
        if ($result) {
            return redirect('/subjectlist');
        }
    }

    public function subjectedit($id) {
        $result['result'] = DB::table('subject')
                ->where('id', $id)
                ->get();
        return view('subjectedit', $result);
    }

    public function subjectdelete($id) {
        DB::table('teacher_subject_assignment')->where('subject_id', $id)->delete();
        DB::table('subject')->where('id', $id)->delete();
        return redirect('/subjectlist');
    }

    public function subjectlist(Request $req) {
        $result['result'] = DB::table('subject')->get();

        return response()->view('subjectlist', $result);
    }

    public function subjectinsert(Request $req) {
        $subject_name = $req->input('subject_name');
        $data = [
            'subject_name' => $subject_name
        ];
        $result = DB::table('subject')->insert($data);
        if ($result) {
            return redirect('/subjectadd');
        } else {
            echo 'not insert';
        }
    }

}
