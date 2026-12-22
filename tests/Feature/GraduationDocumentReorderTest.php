<?php

namespace Tests\Feature;

use App\Models\RequirementDocument;
use App\Models\User;
use Tests\TestCase;

class GraduationDocumentReorderTest extends TestCase
{
    public function test_documents_index_renders_wisuda_and_ijazah_tabs(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('graduation.documents.index', ['stage' => 'wisuda']))
            ->assertOk()
            ->assertSee('Pemberkasan Wisuda')
            ->assertSee('Pengambilan Ijazah');

        $this->actingAs($admin)
            ->get(route('graduation.documents.index', ['stage' => 'ijazah']))
            ->assertOk()
            ->assertSee('Pengambilan Ijazah');
    }

    public function test_reorder_endpoint_updates_stage_order_and_reflects_in_ordered_scope(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $wisudaDocs = RequirementDocument::forStage(RequirementDocument::STAGE_WISUDA)
            ->orderedForStage(RequirementDocument::STAGE_WISUDA)
            ->get();

        $this->assertGreaterThanOrEqual(2, $wisudaDocs->count());

        $originalOrder = $wisudaDocs->pluck('id')->all();
        // Swap first two documents
        $swappedOrder = $originalOrder;
        [$swappedOrder[0], $swappedOrder[1]] = [$swappedOrder[1], $swappedOrder[0]];

        try {
            $this->actingAs($admin)
                ->postJson(route('graduation.documents.reorder'), [
                    'stage' => 'wisuda',
                    'order' => $swappedOrder,
                ])
                ->assertOk()
                ->assertJson(['ok' => true]);

            $afterIds = RequirementDocument::forStage(RequirementDocument::STAGE_WISUDA)
                ->orderedForStage(RequirementDocument::STAGE_WISUDA)
                ->pluck('id')
                ->all();

            $this->assertSame($swappedOrder[0], $afterIds[0]);
            $this->assertSame($swappedOrder[1], $afterIds[1]);
        } finally {
            // Restore original order so seeded DB stays intact
            $this->actingAs($admin)->postJson(route('graduation.documents.reorder'), [
                'stage' => 'wisuda',
                'order' => $originalOrder,
            ]);
        }
    }
}
