//#region src/scripts/video.ts
var e = (e) => {
	let t = e.querySelector("video");
	if (t) {
		t.play(), t.focus();
		return;
	}
	let n = e.querySelector("iframe");
	if (n) {
		let e = new URL(n.src, location.href);
		e.searchParams.set("autoplay", "1"), n.src = e.href, n.allow = [n.allow, "autoplay"].filter(Boolean).join("; "), n.focus();
	}
}, t = "kumano-kodo.external-media", n = () => {
	try {
		return localStorage.getItem(t) === "allow";
	} catch {
		return !1;
	}
}, r = (e) => {
	try {
		e ? localStorage.setItem(t, "allow") : localStorage.removeItem(t);
	} catch {}
}, i = {
	youtube: "YouTube",
	vimeo: "Vimeo"
}, a = (e, t, a) => {
	let o = i[e.dataset.video ?? ""], s = (o ? e.ownerDocument.querySelector("template.video-consent-source") : null)?.content.firstElementChild?.cloneNode(!0);
	if (!(s instanceof HTMLElement) || n()) {
		a();
		return;
	}
	let c = s.querySelector(".video-consent-message");
	c && (c.textContent = (c.textContent ?? "").replaceAll("%1$s", o)), t.append(s);
	let l = s.querySelector(".button");
	l?.addEventListener("click", () => {
		s.querySelector(".choice-input")?.checked && r(!0), s.remove(), a();
	}), l?.focus();
}, o = (t) => {
	let n = t.querySelector("template.video-source");
	!n || "playing" in t.dataset || (t.dataset.playing = "", a(t, t, () => {
		let r = document.createElement("div");
		r.className = "video-stage", r.append(n.content.cloneNode(!0)), t.append(r), e(r);
	}));
}, s = (e = document) => {
	e.querySelectorAll(".media-consent .choice-input").forEach((e) => e.checked = n());
}, c = (e) => {
	let t = (e) => {
		let t = e.target instanceof HTMLInputElement ? e.target : null;
		t?.closest(".media-consent") && r(t.checked);
	};
	return e.addEventListener("change", t), s(e), () => e.removeEventListener("change", t);
}, l = (e) => {
	let t = (e) => {
		let t = (e.target instanceof Element ? e.target.closest(".video-play") : null)?.closest(".video");
		t && o(t);
	};
	return e.addEventListener("click", t), () => e.removeEventListener("click", t);
};
//#endregion
export { a as i, l as n, e as r, c as t };
