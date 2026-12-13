package com.dompulppob.sr;

import android.util.Base64;

import org.json.JSONObject;

import java.security.MessageDigest;
import java.security.SecureRandom;

import javax.crypto.Cipher;
import javax.crypto.spec.IvParameterSpec;
import javax.crypto.spec.SecretKeySpec;

public class CryptoHelper {
    private static final String DT17_ENC_SECRET = "dt17_sec_vault_2026_9948291048123";

    private static byte[] deriveKey(String sid) throws Exception {
        String material = (sid != null && !sid.isEmpty())
            ? (DT17_ENC_SECRET + ":" + sid)
            : DT17_ENC_SECRET;
        MessageDigest md = MessageDigest.getInstance("SHA-256");
        return md.digest(material.getBytes("UTF-8"));
    }

    public static String encryptPayload(String plainJson, String sid) throws Exception {
        byte[] keyBytes = deriveKey(sid);
        byte[] iv = new byte[16];
        new SecureRandom().nextBytes(iv);

        Cipher cipher = Cipher.getInstance("AES/CBC/PKCS5Padding");
        cipher.init(Cipher.ENCRYPT_MODE, new SecretKeySpec(keyBytes, "AES"), new IvParameterSpec(iv));
        byte[] encBytes = cipher.doFinal(plainJson.getBytes("UTF-8"));

        JSONObject payload = new JSONObject();
        payload.put("_sec", Base64.encodeToString(encBytes, Base64.NO_WRAP));
        payload.put("_iv", Base64.encodeToString(iv, Base64.NO_WRAP));
        payload.put("_t", System.currentTimeMillis());
        if (sid != null && !sid.isEmpty()) {
            payload.put("_sid", sid);
        }
        return payload.toString();
    }

    public static String decryptResponseIfNeeded(String rawResponse, String activeSid) {
        if (rawResponse == null || rawResponse.trim().isEmpty()) return rawResponse;
        try {
            JSONObject obj = new JSONObject(rawResponse);
            if (!obj.has("_sec") || !obj.has("_iv")) {
                return rawResponse;
            }
            String b64Cipher = obj.optString("_sec", "");
            String b64Iv = obj.optString("_iv", "");
            String respSid = obj.optString("_sid", "");
            if (respSid.isEmpty()) respSid = activeSid;

            byte[] cipherBytes = Base64.decode(b64Cipher, Base64.DEFAULT);
            byte[] ivBytes = Base64.decode(b64Iv, Base64.DEFAULT);

            try {
                return decryptRaw(cipherBytes, ivBytes, respSid);
            } catch (Exception firstErr) {
                if (respSid != null && !respSid.isEmpty()) {
                    return decryptRaw(cipherBytes, ivBytes, "");
                }
                throw firstErr;
            }
        } catch (Exception e) {
            return rawResponse;
        }
    }

    private static String decryptRaw(byte[] cipherBytes, byte[] ivBytes, String sid) throws Exception {
        byte[] keyBytes = deriveKey(sid);
        Cipher cipher = Cipher.getInstance("AES/CBC/PKCS5Padding");
        cipher.init(Cipher.DECRYPT_MODE, new SecretKeySpec(keyBytes, "AES"), new IvParameterSpec(ivBytes));
        byte[] plain = cipher.doFinal(cipherBytes);
        return new String(plain, "UTF-8");
    }
}

