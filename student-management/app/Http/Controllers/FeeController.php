<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Clazz;
use App\Models\FeeCategory;
use App\Models\FeeInvoice;
use App\Models\FeePayment;
use App\Models\FeeStructure;
use App\Models\Section;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class FeeController extends Controller
{
    public function categories()
    {
        $categories = FeeCategory::latest()->paginate(10);

        return view('fees.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        FeeCategory::create($request->all());

        return redirect()->route('fees.categories')->with('success', 'Category created successfully');
    }

    public function updateCategory(Request $request, FeeCategory $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category->update($request->all());

        return redirect()->route('fees.categories')->with('success', 'Category updated successfully');
    }

    public function destroyCategory(FeeCategory $category)
    {
        $category->delete();

        return redirect()->route('fees.categories')->with('success', 'Category deleted successfully');
    }

    public function structures(Request $request)
    {
        $academicYearId = $request->get('academic_year_id', AcademicYear::where('is_active', true)->first()?->id);

        $structures = FeeStructure::where('academic_year_id', $academicYearId)
            ->with('feeCategory', 'clazz')
            ->get();

        $categories = FeeCategory::all();
        $classes = Clazz::where('academic_year_id', $academicYearId)->get();
        $academicYears = AcademicYear::all();

        return view('fees.structures', compact('structures', 'categories', 'classes', 'academicYears', 'academicYearId'));
    }

    public function storeStructure(Request $request)
    {
        $request->validate([
            'fee_category_id' => 'required|exists:fee_categories,id',
            'class_id' => 'required|exists:classes,id',
            'amount' => 'required|numeric|min:0',
            'type' => 'required|in:one-time,monthly,quarterly,annual',
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);

        FeeStructure::create($request->all());

        return redirect()->route('fees.structures')->with('success', 'Fee structure created successfully');
    }

    public function updateStructure(Request $request, FeeStructure $structure)
    {
        $request->validate([
            'fee_category_id' => 'required|exists:fee_categories,id',
            'class_id' => 'required|exists:classes,id',
            'amount' => 'required|numeric|min:0',
            'type' => 'required|in:one-time,monthly,quarterly,annual',
        ]);

        $structure->update($request->all());

        return redirect()->route('fees.structures')->with('success', 'Fee structure updated successfully');
    }

    public function destroyStructure(FeeStructure $structure)
    {
        $structure->delete();

        return redirect()->route('fees.structures')->with('success', 'Fee structure deleted successfully');
    }

    public function invoices(Request $request)
    {
        $status = $request->get('status');

        $invoices = FeeInvoice::with('student', 'feeStructure.feeCategory', 'academicYear')
            ->when($status, function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->latest()
            ->paginate(20);

        return view('fees.invoices', compact('invoices'));
    }

    public function createInvoice(Request $request)
    {
        $academicYearId = $request->get('academic_year_id', AcademicYear::where('is_active', true)->first()?->id);

        $structures = FeeStructure::where('academic_year_id', $academicYearId)
            ->with('feeCategory', 'clazz')
            ->get();

        $students = User::where('role', 'student')
            ->whereHas('studentEnrollments', function ($q) use ($academicYearId) {
                $q->where('academic_year_id', $academicYearId)->where('status', 'active');
            })
            ->get();

        $academicYears = AcademicYear::all();

        return view('fees.create-invoice', compact('structures', 'students', 'academicYears', 'academicYearId'));
    }

    public function getSections($classId)
    {
        $sections = Section::where('class_id', $classId)->get();

        return response()->json($sections);
    }

    public function storeInvoice(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'fee_structure_id' => 'required|exists:fee_structures,id',
            'due_date' => 'required|date',
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);

        $structure = FeeStructure::find($request->fee_structure_id);

        $invoiceNumber = 'INV-'.strtoupper(Str::random(10));

        FeeInvoice::create([
            'invoice_number' => $invoiceNumber,
            'student_id' => $request->student_id,
            'fee_structure_id' => $request->fee_structure_id,
            'amount' => $structure->amount,
            'paid_amount' => 0,
            'status' => 'pending',
            'due_date' => $request->due_date,
            'academic_year_id' => $request->academic_year_id,
        ]);

        return redirect()->route('fees.invoices')->with('success', 'Invoice created successfully');
    }

    public function payInvoice(Request $request, FeeInvoice $invoice)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'nullable|string',
            'transaction_id' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        FeePayment::create([
            'fee_invoice_id' => $invoice->id,
            'amount' => $request->amount,
            'payment_date' => now(),
            'payment_method' => $request->payment_method,
            'transaction_id' => $request->transaction_id,
            'notes' => $request->notes,
            'received_by' => Auth::id(),
        ]);

        $invoice->paid_amount += $request->amount;

        if ($invoice->paid_amount >= $invoice->amount) {
            $invoice->status = 'paid';
            $invoice->paid_date = now();
        } elseif ($invoice->paid_amount > 0) {
            $invoice->status = 'partial';
        }

        $invoice->save();

        return redirect()->route('fees.invoices')->with('success', 'Payment recorded successfully');
    }

    public function invoicePrint(FeeInvoice $invoice)
    {
        $invoice->load('student', 'feeStructure.feeCategory', 'payments.receivedBy', 'academicYear');

        return view('fees.invoice-print', compact('invoice'));
    }

    public function myFees()
    {
        $user = Auth::user();

        $invoices = FeeInvoice::where('student_id', $user->id)
            ->with('feeStructure.feeCategory', 'academicYear')
            ->latest()
            ->get();

        $totalPending = $invoices->whereIn('status', ['pending', 'partial'])->sum('due_amount');

        return view('fees.my-fees', compact('invoices', 'totalPending'));
    }
}
