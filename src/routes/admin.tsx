import { createFileRoute, Link } from "@tanstack/react-router";
import { useQuery, useMutation, useQueryClient } from "@tanstack/react-query";
import { useEffect, useState, type FormEvent } from "react";
import type { Session } from "@supabase/supabase-js";
import { toast } from "sonner";
import { Pencil, Trash2, LogOut, Plus } from "lucide-react";
import { supabase } from "@/integrations/supabase/client";
import { projectsQuery, type Project } from "@/lib/projects";
import { Logo } from "@/components/Logo";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Textarea } from "@/components/ui/textarea";

export const Route = createFileRoute("/admin")({
  head: () => ({
    meta: [
      { title: "Admin — JIA Digital" },
      { name: "description", content: "Manage JIA Digital portfolio projects." },
      { property: "og:title", content: "Admin — JIA Digital" },
      { property: "og:description", content: "Manage JIA Digital portfolio projects." },
      { property: "og:type", content: "website" },
      { name: "twitter:card", content: "summary" },
      { name: "robots", content: "noindex" },
    ],
  }),
  component: AdminPage,
});

function AdminPage() {
  const [session, setSession] = useState<Session | null>(null);
  const [ready, setReady] = useState(false);
  useEffect(() => {
    const { data } = supabase.auth.onAuthStateChange((_e, s) => setSession(s));
    supabase.auth.getSession().then(({ data: d }) => { setSession(d.session); setReady(true); });
    return () => data.subscription.unsubscribe();
  }, []);

  const userId = session?.user.id;
  const role = useQuery({
    queryKey: ["is-admin", userId],
    enabled: !!userId,
    queryFn: async () => {
      const { data, error } = await supabase.from("user_roles").select("role").eq("role", "admin").maybeSingle();
      if (error) throw new Error(error.message);
      return !!data;
    },
  });

  return (
    <div className="min-h-screen bg-background">
      <header className="flex items-center justify-between border-b border-border px-6 py-4">
        <Link to="/"><Logo className="h-10" /></Link>
        {session && (
          <Button variant="ghost" size="sm" onClick={() => supabase.auth.signOut()}>
            <LogOut className="h-4 w-4" /> Sign out
          </Button>
        )}
      </header>
      <main className="mx-auto max-w-5xl px-6 py-10">
        {!ready ? null : !session ? (
          <AuthForm />
        ) : role.isPending ? (
          <p className="text-muted-foreground">Checking access…</p>
        ) : role.data ? (
          <ProjectsManager />
        ) : (
          <p className="text-muted-foreground">This account doesn't have admin access.</p>
        )}
      </main>
    </div>
  );
}

function AuthForm() {
  const [mode, setMode] = useState<"in" | "up">("in");
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [busy, setBusy] = useState(false);
  async function submit(e: FormEvent) {
    e.preventDefault();
    setBusy(true);
    const res = mode === "in"
      ? await supabase.auth.signInWithPassword({ email, password })
      : await supabase.auth.signUp({ email, password, options: { emailRedirectTo: `${window.location.origin}/admin` } });
    setBusy(false);
    if (res.error) { toast.error(res.error.message); return; }
    if (mode === "up" && !res.data.session) toast.success("Check your email to confirm your account.");
  }
  return (
    <form onSubmit={submit} className="mx-auto max-w-sm space-y-4 rounded-2xl border border-border bg-card p-8">
      <h1 className="font-display text-3xl">{mode === "in" ? "Admin sign in" : "Create admin account"}</h1>
      <div className="space-y-2"><Label htmlFor="email">Email</Label><Input id="email" type="email" required value={email} onChange={(e) => setEmail(e.target.value)} /></div>
      <div className="space-y-2"><Label htmlFor="password">Password</Label><Input id="password" type="password" required minLength={6} value={password} onChange={(e) => setPassword(e.target.value)} /></div>
      <Button type="submit" className="w-full" disabled={busy}>{mode === "in" ? "Sign in" : "Create account"}</Button>
      <button type="button" className="w-full text-sm text-muted-foreground hover:text-foreground" onClick={() => setMode(mode === "in" ? "up" : "in")}>
        {mode === "in" ? "No account yet? Create one" : "Already have an account? Sign in"}
      </button>
    </form>
  );
}

type Draft = { id?: string; title: string; category: string; year: string; description: string; tags: string; link: string; image_url: string; sort_order: string };
const empty: Draft = { title: "", category: "", year: String(new Date().getFullYear()), description: "", tags: "", link: "", image_url: "", sort_order: "0" };

function ProjectsManager() {
  const qc = useQueryClient();
  const { data: projects = [] } = useQuery(projectsQuery);
  const [draft, setDraft] = useState<Draft | null>(null);
  const [file, setFile] = useState<File | null>(null);

  const save = useMutation({
    mutationFn: async (d: Draft) => {
      let image_url = d.image_url.trim();
      if (file) {
        const path = `${crypto.randomUUID()}-${file.name.replace(/[^a-zA-Z0-9.]/g, "_")}`;
        const up = await supabase.storage.from("project-images").upload(path, file);
        if (up.error) throw new Error(up.error.message);
        const signed = await supabase.storage.from("project-images").createSignedUrl(path, 60 * 60 * 24 * 365 * 10);
        if (signed.error) throw new Error(signed.error.message);
        image_url = signed.data.signedUrl;
      }
      const row = {
        title: d.title.trim(), category: d.category.trim(), year: Number(d.year) || new Date().getFullYear(),
        description: d.description.trim(), link: d.link.trim(), image_url, sort_order: Number(d.sort_order) || 0,
        tags: d.tags.split(",").map((t) => t.trim()).filter(Boolean),
      };
      const res = d.id ? await supabase.from("projects").update(row).eq("id", d.id) : await supabase.from("projects").insert(row);
      if (res.error) throw new Error(res.error.message);
    },
    onSuccess: () => { toast.success("Project saved"); setDraft(null); setFile(null); qc.invalidateQueries({ queryKey: ["projects"] }); },
    onError: (e) => toast.error(e.message),
  });

  const remove = useMutation({
    mutationFn: async (id: string) => {
      const { error } = await supabase.from("projects").delete().eq("id", id);
      if (error) throw new Error(error.message);
    },
    onSuccess: () => { toast.success("Project deleted"); qc.invalidateQueries({ queryKey: ["projects"] }); },
    onError: (e) => toast.error(e.message),
  });

  const edit = (p: Project) => setDraft({ id: p.id, title: p.title, category: p.category, year: String(p.year), description: p.description, tags: p.tags.join(", "), link: p.link, image_url: p.image_url, sort_order: String(p.sort_order) });
  const set = (k: keyof Draft) => (e: { target: { value: string } }) => setDraft((d) => (d ? { ...d, [k]: e.target.value } : d));

  return (
    <div className="space-y-8">
      <div className="flex items-center justify-between gap-4">
        <h1 className="font-display text-4xl">Projects</h1>
        <Button onClick={() => { setDraft(empty); setFile(null); }}><Plus className="h-4 w-4" /> Add project</Button>
      </div>

      {draft && (
        <form onSubmit={(e) => { e.preventDefault(); save.mutate(draft); }} className="grid gap-4 rounded-2xl border border-primary/40 bg-card p-6 md:grid-cols-2">
          <h2 className="font-display text-2xl md:col-span-2">{draft.id ? "Edit project" : "New project"}</h2>
          <div className="space-y-2"><Label htmlFor="title">Title</Label><Input id="title" required maxLength={100} value={draft.title} onChange={set("title")} /></div>
          <div className="space-y-2"><Label htmlFor="category">Category</Label><Input id="category" maxLength={60} value={draft.category} onChange={set("category")} placeholder="Website, Branding…" /></div>
          <div className="space-y-2"><Label htmlFor="year">Year</Label><Input id="year" type="number" value={draft.year} onChange={set("year")} /></div>
          <div className="space-y-2"><Label htmlFor="order">Order on the rings</Label><Input id="order" type="number" value={draft.sort_order} onChange={set("sort_order")} /></div>
          <div className="space-y-2 md:col-span-2"><Label htmlFor="desc">Description</Label><Textarea id="desc" maxLength={500} value={draft.description} onChange={set("description")} /></div>
          <div className="space-y-2"><Label htmlFor="tags">Tags (comma separated)</Label><Input id="tags" value={draft.tags} onChange={set("tags")} placeholder="Web, UI/UX" /></div>
          <div className="space-y-2"><Label htmlFor="link">Project link</Label><Input id="link" type="url" value={draft.link} onChange={set("link")} placeholder="https://" /></div>
          <div className="space-y-2"><Label htmlFor="file">Screenshot upload</Label><Input id="file" type="file" accept="image/*" onChange={(e) => setFile(e.target.files?.[0] ?? null)} /></div>
          <div className="space-y-2"><Label htmlFor="img">…or image URL</Label><Input id="img" value={draft.image_url} onChange={set("image_url")} placeholder="https://" /></div>
          <div className="flex gap-2 md:col-span-2">
            <Button type="submit" disabled={save.isPending}>{save.isPending ? "Saving…" : "Save project"}</Button>
            <Button type="button" variant="ghost" onClick={() => setDraft(null)}>Cancel</Button>
          </div>
        </form>
      )}

      <ul className="grid gap-3">
        {projects.map((p) => (
          <li key={p.id} className="grid grid-cols-[auto_minmax(0,1fr)_auto] items-center gap-4 rounded-xl border border-border bg-card p-3">
            {p.image_url ? <img src={p.image_url} alt="" className="h-14 w-14 shrink-0 rounded-full object-cover" /> : <div className="h-14 w-14 rounded-full bg-muted" />}
            <div className="min-w-0">
              <p className="truncate font-medium">{p.title}</p>
              <p className="truncate text-sm text-muted-foreground">{p.category} · {p.year}</p>
            </div>
            <div className="flex shrink-0 gap-1">
              <Button size="icon" variant="ghost" aria-label={`Edit ${p.title}`} onClick={() => edit(p)}><Pencil className="h-4 w-4" /></Button>
              <Button size="icon" variant="ghost" aria-label={`Delete ${p.title}`} onClick={() => { if (confirm(`Delete ${p.title}?`)) remove.mutate(p.id); }}><Trash2 className="h-4 w-4" /></Button>
            </div>
          </li>
        ))}
      </ul>
    </div>
  );
}
