package com.dompulppob.sr;

import android.content.Context;
import android.content.SharedPreferences;

import org.json.JSONArray;
import org.json.JSONObject;

import java.util.ArrayList;
import java.util.HashSet;
import java.util.List;
import java.util.Set;

public class PrefsManager {
    private static final String PREF_NAME = "dompul_ppob_prefs_v1";
    private static final String K_TOKEN = "session_token";
    private static final String K_USER = "username";
    private static final String K_API_KEY = "api_key";
    private static final String K_DEDICATED = "is_dedicated";
    private static final String K_SOUND = "sound_enabled";
    private static final String K_VOICED = "voiced_refs";
    private static final String K_PENDING = "pending_tickets";
    private static final String K_BASELINE = "history_baseline_done";

    private final SharedPreferences sp;

    public PrefsManager(Context ctx) {
        sp = ctx.getApplicationContext().getSharedPreferences(PREF_NAME, Context.MODE_PRIVATE);
    }

    public synchronized void saveSession(String token, String username, String apiKey, boolean sound, boolean dedicated) {
        String prevUser = sp.getString(K_USER, "");
        SharedPreferences.Editor ed = sp.edit();
        ed.putString(K_TOKEN, token == null ? "" : token);
        ed.putString(K_USER, username == null ? "" : username);
        ed.putString(K_API_KEY, apiKey == null ? "" : apiKey);
        ed.putBoolean(K_SOUND, sound);
        ed.putBoolean(K_DEDICATED, dedicated);
        if (username != null && !username.equals(prevUser)) {
            ed.putBoolean(K_BASELINE, false);
        }
        ed.apply();
    }

    public synchronized void clearSession() {
        sp.edit()
            .remove(K_TOKEN)
            .remove(K_USER)
            .remove(K_API_KEY)
            .remove(K_DEDICATED)
            .remove(K_PENDING)
            .putBoolean(K_BASELINE, false)
            .apply();
    }

    public String getSessionToken() {
        return sp.getString(K_TOKEN, "");
    }

    public String getUsername() {
        return sp.getString(K_USER, "");
    }

    public String getApiKey() {
        return sp.getString(K_API_KEY, "");
    }

    public boolean isDedicated() {
        return sp.getBoolean(K_DEDICATED, false);
    }

    public boolean isSoundEnabled() {
        return sp.getBoolean(K_SOUND, true);
    }

    public void setSoundEnabled(boolean on) {
        sp.edit().putBoolean(K_SOUND, on).apply();
    }

    public boolean isBaselineDone() {
        return sp.getBoolean(K_BASELINE, false);
    }

    public void setBaselineDone(boolean done) {
        sp.edit().putBoolean(K_BASELINE, done).apply();
    }

    public synchronized boolean hasVoicedRef(String refId) {
        if (refId == null || refId.trim().isEmpty()) return false;
        return getVoicedRefSet().contains(refId.trim());
    }

    public synchronized void markVoicedRef(String refId) {
        if (refId == null || refId.trim().isEmpty()) return;
        List<String> list = getVoicedRefList();
        String s = refId.trim();
        if (!list.contains(s)) {
            list.add(s);
            while (list.size() > 150) {
                list.remove(0);
            }
            JSONArray arr = new JSONArray();
            for (String item : list) arr.put(item);
            sp.edit().putString(K_VOICED, arr.toString()).apply();
        }
    }

    public synchronized void mergeVoicedRefsJson(String jsonArrayStr) {
        if (jsonArrayStr == null || jsonArrayStr.trim().isEmpty()) return;
        try {
            JSONArray incoming = new JSONArray(jsonArrayStr);
            List<String> list = getVoicedRefList();
            Set<String> set = new HashSet<String>(list);
            for (int i = 0; i < incoming.length(); i++) {
                String r = incoming.optString(i, "").trim();
                if (!r.isEmpty() && !set.contains(r)) {
                    list.add(r);
                    set.add(r);
                }
            }
            while (list.size() > 150) list.remove(0);
            JSONArray out = new JSONArray();
            for (String item : list) out.put(item);
            sp.edit().putString(K_VOICED, out.toString()).apply();
        } catch (Exception ignored) {}
    }

    private Set<String> getVoicedRefSet() {
        return new HashSet<String>(getVoicedRefList());
    }

    private List<String> getVoicedRefList() {
        List<String> list = new ArrayList<String>();
        try {
            JSONArray arr = new JSONArray(sp.getString(K_VOICED, "[]"));
            for (int i = 0; i < arr.length(); i++) {
                String s = arr.optString(i, "").trim();
                if (!s.isEmpty()) list.add(s);
            }
        } catch (Exception ignored) {}
        return list;
    }

    public synchronized void savePendingTicket(String ticketJson) {
        if (ticketJson == null || ticketJson.trim().isEmpty()) return;
        try {
            JSONObject incoming = new JSONObject(ticketJson);
            String id = extractTicketId(incoming);
            if (id.isEmpty()) return;

            JSONArray arr = getPendingTickets();
            JSONArray next = new JSONArray();
            for (int i = 0; i < arr.length(); i++) {
                JSONObject o = arr.optJSONObject(i);
                if (o == null) continue;
                if (!id.equals(extractTicketId(o))) {
                    next.put(o);
                }
            }
            if (!incoming.has("time")) {
                incoming.put("time", System.currentTimeMillis());
            }
            next.put(incoming);
            sp.edit().putString(K_PENDING, next.toString()).apply();
        } catch (Exception ignored) {}
    }

    public synchronized void removePendingTicket(String refId) {
        try {
            JSONArray arr = getPendingTickets();
            JSONArray next = new JSONArray();
            for (int i = 0; i < arr.length(); i++) {
                JSONObject o = arr.optJSONObject(i);
                if (o == null) continue;
                String id = extractTicketId(o);
                boolean isDed = o.optBoolean("is_dedicated", false) || id.startsWith("TP1_");
                if (refId == null || refId.trim().isEmpty()) {
                    if (!isDed) next.put(o);
                } else if (!refId.trim().equals(id)) {
                    next.put(o);
                }
            }
            sp.edit().putString(K_PENDING, next.toString()).apply();
        } catch (Exception ignored) {}
    }

    public synchronized JSONArray getPendingTickets() {
        try {
            return new JSONArray(sp.getString(K_PENDING, "[]"));
        } catch (Exception e) {
            return new JSONArray();
        }
    }

    public static String extractTicketId(JSONObject o) {
        if (o == null) return "";
        String id = o.optString("id", "").trim();
        if (id.isEmpty()) id = o.optString("ref_id", "").trim();
        if (id.isEmpty()) id = o.optString("refid_h2h", "").trim();
        return id;
    }
}

