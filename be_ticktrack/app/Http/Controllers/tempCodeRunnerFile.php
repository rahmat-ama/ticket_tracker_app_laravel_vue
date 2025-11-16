<?php
return response()->json([
                'message' => 'Ticket Berhasil Dimuat',
                'data' => TicketResource::collection($ticket)
            ], 200);