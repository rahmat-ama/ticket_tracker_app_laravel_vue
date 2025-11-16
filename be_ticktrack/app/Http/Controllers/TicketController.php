<?php

namespace App\Http\Controllers;

use App\Http\Requests\TicketReplyStoreRequest;
use App\Http\Requests\TicketStoreRequest;
use App\Http\Resources\TicketReplyResource;
use App\Http\Resources\TicketResource;
use App\Models\Ticket;
use App\Models\TicketReply;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $query = Ticket::with('user')
                    ->with('ticketReplies')
                    ->orderBy('created_at', 'desc');
        
            if ($request->search) {
                $query->where(function($q) use ($request) {
                    $q->where('code', 'like', '%' . $request->search . '%')
                    ->orWhere('title', 'like', '%' . $request->search . '%');
            });
            }
            if ($request->status) {
                $query->where('status', $request->status);
            }
            if ($request->priority) {
                $query->where('priority', $request->priority);
            }
            if (Auth::user()->role == 'user') {
                $query->where('user_id', Auth::user()->id);
            }
        
            $ticket = $query->paginate(5);
        
            return TicketResource::collection($ticket)->additional([
                'message' => 'Ticket Berhasil Dimuat',
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Terjadi Kesalahan',
                'data' => \null
            ], 200);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TicketStoreRequest $request)
    {
        $data = $request->validated();
        
        DB::beginTransaction();

        try {
            // Generate code terus menerus sampai menjadi unique
            do {
                $code = 'TIC' . \str_pad(\rand(1, 100000), 6, '0', \STR_PAD_LEFT);
            } while (Ticket::where('code', $code)->exists());

            $ticket = Ticket::create([
                'user_id' => Auth::user()->id,
                'code' => $code,
                // Atau dengan auto-increment based sehingga berurutan
                // 'code' => 'TIC' . str_pad(Ticket::count() + 1, 4, '0', STR_PAD_LEFT) 
                'title' => $data['title'],
                'description' => $data['description'],
                'priority' => $data['priority']
            ]);
            $ticket->load('user');

            DB::commit();

            return response()->json([
                'message' => 'Ticket Berhasil Dibuat',
                'data' => new TicketResource($ticket->with('user')->find($ticket->id))
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Terjadi Kesalahan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($code)
    {
        try {
            $ticket = Ticket::with(['user', 'ticketReplies.user'])
                            ->where('code', $code)->first();
            if (!$ticket) {
                return response()->json([
                    'message' => 'Ticket Tidak Ditemukan',
                ], 404);
            }
            if ((Auth::user()->role == 'user')  && ($ticket->user_id != Auth::user()->id)) {
                return response()->json([
                    'message' => 'Anda tidak diperbolehkan mengakses ticket ini'
                ], 403);
            }

            return response()->json([
                'message' => 'Ticket Berhasil Dimuat',
                'data' => new TicketResource($ticket)
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi Kesalahan',
                'error' => $e
            ], 500);
        }
    }

    public function replyStore(TicketReplyStoreRequest $request, string $code)
    {
        $data = $request->validated();

        DB::beginTransaction();

        try {
            $ticket = Ticket::where('code', $code)->first();

            if (!$ticket) {
                return response()->json([
                    'message' => 'Ticket Tidak Ditemukan',
                ], 404);
            }
            if ((Auth::user()->role == 'user') && $ticket->user_id != Auth::user()->id) {
                return response()->json([
                    'message' => 'Anda tidak diperbolehkan membalas ticket ini'
                ], 403);
            }

            $ticketReply = TicketReply::create([
                'ticket_id' => $ticket->id,
                'user_id' => Auth::user()->id,
                'content' => $data['content']
            ]);
            $ticketReply->load('user');
            $ticketReply->load('ticket');

            if (Auth::user()->role == 'admin') {
                $ticket->status = $data['status'];
                if ($data['status'] == 'resolved') {
                    $ticket->completed_at = \now();
                }
                $ticket->save();
            }

            DB::commit();

            return response()->json([
                'message' => 'Ticket Reply Berhasil Ditambahkan',
                'data' => new TicketReplyResource($ticketReply)
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Terjadi Kesalahan',
                'error' => $e
            ], 200);
        }
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ticket $ticket)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket)
    {
        //
    }
}
