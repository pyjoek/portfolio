import { queryOptions } from "@tanstack/react-query";
import { supabase } from "@/integrations/supabase/client";
import type { Database } from "@/integrations/supabase/types";

export type Project = Database["public"]["Tables"]["projects"]["Row"];

export const projectsQuery = queryOptions({
  queryKey: ["projects"],
  queryFn: async (): Promise<Project[]> => {
    const { data, error } = await supabase
      .from("projects")
      .select("*")
      .order("sort_order", { ascending: true })
      .order("created_at", { ascending: true });
    if (error) throw new Error(error.message);
    return data;
  },
});

/** Splits projects between the outer (larger) and inner ring. */
export function splitRings<T>(items: T[]): { outer: T[]; inner: T[] } {
  if (items.length <= 3) return { outer: items, inner: [] };
  const outerCount = Math.ceil(items.length * 0.6);
  return { outer: items.slice(0, outerCount), inner: items.slice(outerCount) };
}
