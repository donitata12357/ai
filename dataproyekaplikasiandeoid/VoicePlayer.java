package com.dompulppob.sr;

import android.content.Context;
import android.content.res.AssetFileDescriptor;
import android.media.AudioManager;
import android.media.MediaPlayer;
import android.media.ToneGenerator;
import android.os.PowerManager;

import java.util.ArrayList;
import java.util.List;
import java.util.concurrent.CountDownLatch;
import java.util.concurrent.ExecutorService;
import java.util.concurrent.Executors;
import java.util.concurrent.TimeUnit;

public class VoicePlayer {
    private static final String[] DIGITS = {
        "nol_2.ogg", "satu_2.ogg", "dua_2.ogg", "tiga_2.ogg", "empat_2.ogg",
        "lima_2.ogg", "enam_2.ogg", "tujuh_2.ogg", "delapan_2.ogg", "sembilan_2.ogg"
    };

    private static VoicePlayer instance;
    private final Context appCtx;
    private final ExecutorService executor = Executors.newSingleThreadExecutor();

    private VoicePlayer(Context ctx) {
        this.appCtx = ctx.getApplicationContext();
    }

    public static synchronized VoicePlayer get(Context ctx) {
        if (instance == null) {
            instance = new VoicePlayer(ctx);
        }
        return instance;
    }

    public void speakAmount(final long amount, final boolean skipChime) {
        if (amount <= 0) return;
        executor.execute(new Runnable() {
				@Override
				public void run() {
					PowerManager.WakeLock wl = null;
					AudioManager am = (AudioManager) appCtx.getSystemService(Context.AUDIO_SERVICE);
					try {
						PowerManager pm = (PowerManager) appCtx.getSystemService(Context.POWER_SERVICE);
						if (pm != null) {
							wl = pm.newWakeLock(PowerManager.PARTIAL_WAKE_LOCK, "dompul:voice_lock");
							wl.acquire(30000L);
						}
						if (am != null) {
							am.requestAudioFocus(null, AudioManager.STREAM_MUSIC, AudioManager.AUDIOFOCUS_GAIN_TRANSIENT_MAY_DUCK);
						}

						if (!skipChime) {
							playChime();
							Thread.sleep(220);
						}

						List<String> files = buildTerbilangFiles(amount);
						for (String f : files) {
							playAsset("sound/" + f);
						}
						Thread.sleep(180);
					} catch (Exception ignored) {
					} finally {
						if (am != null) {
							try { am.abandonAudioFocus(null); } catch (Exception ignored) {}
						}
						if (wl != null && wl.isHeld()) {
							try { wl.release(); } catch (Exception ignored) {}
						}
					}
				}
			});
    }

    private void playChime() {
        ToneGenerator tg = null;
        try {
            tg = new ToneGenerator(AudioManager.STREAM_MUSIC, 85);
            tg.startTone(ToneGenerator.TONE_PROP_ACK, 180);
            Thread.sleep(220);
        } catch (Exception ignored) {
        } finally {
            if (tg != null) {
                try { tg.release(); } catch (Exception ignored) {}
            }
        }
    }

    private void playAsset(String assetPath) {
        MediaPlayer mp = null;
        AssetFileDescriptor afd = null;
        try {
            afd = appCtx.getAssets().openFd(assetPath);
            mp = new MediaPlayer();
            mp.setAudioStreamType(AudioManager.STREAM_MUSIC);
            mp.setDataSource(afd.getFileDescriptor(), afd.getStartOffset(), afd.getLength());
            final CountDownLatch latch = new CountDownLatch(1);
            mp.setOnCompletionListener(new MediaPlayer.OnCompletionListener() {
					@Override
					public void onCompletion(MediaPlayer mediaPlayer) {
						latch.countDown();
					}
				});
            mp.setOnErrorListener(new MediaPlayer.OnErrorListener() {
					@Override
					public boolean onError(MediaPlayer mediaPlayer, int what, int extra) {
						latch.countDown();
						return true;
					}
				});
            mp.prepare();
            mp.start();
            latch.await(5, TimeUnit.SECONDS);
        } catch (Exception ignored) {
        } finally {
            if (mp != null) {
                try { mp.stop(); } catch (Exception ignored) {}
                try { mp.release(); } catch (Exception ignored) {}
            }
            if (afd != null) {
                try { afd.close(); } catch (Exception ignored) {}
            }
        }
    }

    public static List<String> buildTerbilangFiles(long amount) {
        List<String> out = new ArrayList<String>();
        long n = amount;
        if (n < 0) {
            out.add("minus.mp3");
            n = Math.abs(n);
        }
        if (n == 0) {
            out.add("nol_2.ogg");
            out.add("rupiah_2.ogg");
            return out;
        }

        long[] divs = {1000000000000L, 1000000000L, 1000000L};
        String[] names = {"triliun.mp3", "miliar.mp3", "juta_2.ogg"};
        for (int i = 0; i < divs.length; i++) {
            if (n >= divs[i]) {
                long q = n / divs[i];
                pushUnder1000((int) q, out);
                out.add(names[i]);
                n %= divs[i];
            }
        }

        if (n >= 1000) {
            int rb = (int) (n / 1000);
            if (rb == 1) {
                out.add("seribu_2.ogg");
            } else {
                pushUnder1000(rb, out);
                out.add("ribu_2.ogg");
            }
            n %= 1000;
        }

        if (n > 0) {
            pushUnder1000((int) n, out);
        }
        out.add("rupiah_2.ogg");
        return out;
    }

    private static void pushUnder1000(int x, List<String> out) {
        if (x >= 100) {
            int r = x / 100;
            if (r == 1) {
                out.add("seratus_2.ogg");
            } else {
                out.add(DIGITS[r]);
                out.add("ratus_2.ogg");
            }
            x %= 100;
        }
        if (x >= 20) {
            int p = x / 10;
            out.add(DIGITS[p]);
            out.add("puluh_2.ogg");
            x %= 10;
        } else if (x >= 12) {
            out.add(DIGITS[x - 10]);
            out.add("belas_2.ogg");
            return;
        } else if (x == 11) {
            out.add("sebelas_2.ogg");
            return;
        } else if (x == 10) {
            out.add("sepuluh_2.ogg");
            return;
        }
        if (x > 0) {
            out.add(DIGITS[x]);
        }
    }
}

