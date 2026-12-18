<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Resources\KonserResource;
use App\Models\Konser;
use Illuminate\Http\Request;
use App\Models\Pesanan;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class KonserController extends Controller
{
    private function aturan(): array
    {
        return [
            'nama' => ['required', 'string', 'max:150'],
            'kota' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'integer', 'min:0'],
            'sisa' => ['required', 'integer', 'min:0'],
            'tanggal' => ['required', 'date'],
            'promotor_id' => ['required', 'exists:App\Models\Promotor,id'],
        ];
    }
   public function index(Request $request): AnonymousResourceCollection
    {
        $daftarKonser = Konser::with('promotor')
            ->when($request->query('kota'), function ($query, $kota) {
                $query->where('kota', $kota);
            })
            ->orderBy('tanggal')
            ->get();

        return KonserResource::collection($daftarKonser);
    }   

    public function show(Konser $konser): KonserResource
    {
        return new KonserResource($konser->load('promotor'));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate($this->aturan());

        $konser = Konser::create($data);

        return (new KonserResource($konser->load('promotor')))
            ->response()
            ->setStatusCode(201);
    }

    public function update(
        Request $request,
        Konser $konser
    ): KonserResource
    {
        $data = $request->validate($this->aturan());

        $konser->update($data);

        return new KonserResource($konser->load('promotor'));
    }

    public function destroy(Konser $konser)
    {
        return DB::transaction(function () use ($konser) {

            $terkunci = Konser::lockForUpdate()
                ->findOrFail($konser->id);

            if (Pesanan::where('konser_id', $terkunci->id)->exists()) {
                return response()->json([
                    'message' => 'Konser tidak dapat dihapus karena sudah memiliki pesanan.',
                ], 409);
            }

            $terkunci->delete();

            return response()->noContent();
        });
    }
}
