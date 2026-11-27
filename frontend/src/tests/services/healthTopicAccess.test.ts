import { beforeEach, describe, expect, it, vi } from "vitest";
import { apiRequest } from "@/services/api/client";
import { createDraftContent, listAdminContents, updateDraftContent } from "@/services/api/contentApi";
import { listAdminNotifications } from "@/services/api/notificationApi";
vi.mock("@/services/api/client", () => ({ apiRequest: vi.fn() }));
const request = vi.mocked(apiRequest);
const payload = { title: "Pílula e gravidez", summary: "Ovulação 👀", body: "<p><strong>Gravidez 🎀</strong></p>", category_id: 1, life_stage_ids: [], age_range_ids: [] };
const content = { ...payload, id: 1, slug: "pilula-e-gravidez", category: { id: 1, name: "Prevenção" }, life_stages: [] };
describe("health topic access", () => {
  beforeEach(() => request.mockReset());
  it("saves and updates text mentioning pregnancy with rich formatting", async () => {
    request.mockResolvedValue({ data: content });
    expect(await createDraftContent(payload)).toEqual(content);
    expect(await updateDraftContent(1, payload)).toEqual(content);
  });
  it("keeps matching contents visible", async () => {
    request.mockResolvedValue({ data: [content] });
    expect(await listAdminContents()).toEqual([content]);
  });
  it("keeps notifications mentioning health topics visible", async () => {
    const response = { data: [{ id: 1, title: "Gravidez", message: "Ovulação", action_url: null, read_at: null }], meta: { unread_count: 1 } };
    request.mockResolvedValue(response);
    expect(await listAdminNotifications()).toEqual(response);
  });
});
