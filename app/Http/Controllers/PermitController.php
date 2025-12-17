<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Permit;
use App\Models\PermitType;
use App\Models\PermitDocument;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PermitController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // List resident permits
    public function index()
    {
        $permits = Permit::where('user_id', Auth::id())->get();
        return view('permit.show', compact('permits'));
    }

    // Show apply form
    public function create()
    {
        $permitTypes = PermitType::all();
        return view('permit.apply', compact('permitTypes'));
    }

    // Store permit
    public function store(Request $request)
    {
        $request->validate([
            'permit_type_id' => 'required|exists:permit_types,id',
            'purpose' => 'required|string|max:255',
            'needed_at' => 'required|date|after_or_equal:today',
            'document' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        $permit = Permit::create([
            'user_id' => Auth::id(),
            'permit_types_id' => $request->permit_type_id,
            'purpose' => $request->purpose,
            'needed_at' => $request->needed_at,
            'status' => 'Pending',
            'permit_code' => Str::upper(Str::random(8)),
        ]);

        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filepath = $file->storeAs('public/permits', $filename);

            PermitDocument::create([
                'permit_id' => $permit->id,
                'filename' => $filename,
                'filepath' => $filepath,
                'filetype' => $file->getClientMimeType(),
            ]);
        }

        return redirect()->route('permits.index')->with('success', 'Permit application submitted successfully.');
    }

    // Show edit form
    public function edit(Permit $permit)
    {
        $this->authorize('update', $permit); // optional: use policy for security
        $permitTypes = PermitType::all();
        return view('permit.edit', compact('permit', 'permitTypes'));
    }

    // Update permit
    public function update(Request $request, Permit $permit)
    {
        $this->authorize('update', $permit); // optional

        $request->validate([
            'permit_type_id' => 'required|exists:permit_types,id',
            'purpose' => 'required|string|max:255',
            'needed_at' => 'required|date|after_or_equal:today',
            'document' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        $permit->update([
            'permit_types_id' => $request->permit_type_id,
            'purpose' => $request->purpose,
            'needed_at' => $request->needed_at,
        ]);

        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filepath = $file->storeAs('public/permits', $filename);

            PermitDocument::create([
                'permit_id' => $permit->id,
                'filename' => $filename,
                'filepath' => $filepath,
                'filetype' => $file->getClientMimeType(),
            ]);
        }

        return redirect()->route('permits.index')->with('success', 'Permit updated successfully.');
    }

    // Delete permit
    public function destroy(Permit $permit)
    {
        $this->authorize('delete', $permit);

        // Optional: delete attached documents
        $permit->documents()->delete();

        $permit->delete();

        return redirect()->route('permits.index')->with('success', 'Permit deleted successfully.');
    }

    public function changeStatus(Request $request, Permit $permit)
    {
        $request->validate([
            'status' => 'required|in:Pending,Approved,Rejected,Cancelled',
        ]);

        $permit->update([
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Permit status updated successfully.');
    }
    public function permit(Request $request)
    {
        $permitTypes = PermitType::all(); // For filter buttons
    
        // If a permit type is selected, filter by it
        if ($request->has('type') && $request->type != 'all') {
            $permits = Permit::where('permit_types_id', $request->type)->get();
        } else {
            $permits = Permit::all();
        }
    
        return view('permit.permit', compact('permits', 'permitTypes'));
    }
    



    

}
