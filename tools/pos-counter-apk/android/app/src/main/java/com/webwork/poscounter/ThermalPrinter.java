package com.webwork.poscounter;

import android.annotation.SuppressLint;
import android.bluetooth.BluetoothAdapter;
import android.bluetooth.BluetoothDevice;
import android.bluetooth.BluetoothSocket;
import android.graphics.Bitmap;

import java.io.ByteArrayOutputStream;
import java.io.IOException;
import java.io.OutputStream;
import java.util.UUID;

/** Sends a receipt bitmap to a paired Bluetooth ESC/POS printer as raster image data. */
public final class ThermalPrinter {
	/** 3-inch printers print 72mm at 203 dpi. */
	public static final int DOTS_WIDTH = 576;

	private static final UUID SPP_UUID = UUID.fromString("00001101-0000-1000-8000-00805F9B34FB");
	private static final int BAND_ROWS = 64;
	private static final int BLACK_BELOW_LUMA = 170;

	private ThermalPrinter() {}

	@SuppressLint("MissingPermission")
	public static void print(String address, Bitmap receipt) throws IOException {
		BluetoothAdapter adapter = BluetoothAdapter.getDefaultAdapter();
		if (adapter == null || !adapter.isEnabled()) {
			throw new IOException("Bluetooth is off.");
		}
		byte[] job = buildJob(receipt);
		BluetoothDevice device = adapter.getRemoteDevice(address);
		BluetoothSocket socket = connect(adapter, device);
		try {
			OutputStream out = socket.getOutputStream();
			for (int off = 0; off < job.length; off += 1024) {
				out.write(job, off, Math.min(1024, job.length - off));
				out.flush();
			}
			// Closing the socket right away drops whatever is still in the printer's radio buffer.
			sleep(Math.min(8000, 1200 + job.length / 12));
		} finally {
			try {
				socket.close();
			} catch (IOException ignored) {
			}
		}
	}

	@SuppressLint("MissingPermission")
	private static BluetoothSocket connect(BluetoothAdapter adapter, BluetoothDevice device) throws IOException {
		try {
			adapter.cancelDiscovery();
		} catch (SecurityException ignored) {
		}
		// Secure RFCOMM makes many cheap printers demand a fresh pairing that then rejects the PIN,
		// so only insecure links are used; they reuse the existing pairing without prompting.
		IOException last = null;
		for (int attempt = 0; attempt < 2; attempt++) {
			BluetoothSocket socket = device.createInsecureRfcommSocketToServiceRecord(SPP_UUID);
			try {
				socket.connect();
				return socket;
			} catch (IOException e) {
				last = e;
				closeQuietly(socket);
			}
			BluetoothSocket channel1 = insecureChannel1(device);
			if (channel1 != null) {
				try {
					channel1.connect();
					return channel1;
				} catch (IOException e) {
					last = e;
					closeQuietly(channel1);
				}
			}
			sleep(600);
		}
		throw new IOException("Could not connect to the printer. Make sure it is switched on and nearby.", last);
	}

	/** Some printers do not advertise the SPP record, but listen on RFCOMM channel 1. */
	private static BluetoothSocket insecureChannel1(BluetoothDevice device) {
		try {
			return (BluetoothSocket) device.getClass()
				.getMethod("createInsecureRfcommSocket", int.class)
				.invoke(device, 1);
		} catch (Exception e) {
			return null;
		}
	}

	private static void closeQuietly(BluetoothSocket socket) {
		try {
			socket.close();
		} catch (IOException ignored) {
		}
	}

	private static byte[] buildJob(Bitmap bmp) {
		int width = bmp.getWidth();
		int height = lastInkRow(bmp) + 1;
		int widthBytes = (width + 7) / 8;
		ByteArrayOutputStream out = new ByteArrayOutputStream(widthBytes * height + 1024);

		out.write(0x1B); out.write(0x40); // ESC @  initialise

		int[] row = new int[width];
		for (int top = 0; top < height; top += BAND_ROWS) {
			int rows = Math.min(BAND_ROWS, height - top);
			// GS v 0  raster bit image, normal density
			out.write(0x1D); out.write(0x76); out.write(0x30); out.write(0x00);
			out.write(widthBytes & 0xFF); out.write((widthBytes >> 8) & 0xFF);
			out.write(rows & 0xFF); out.write((rows >> 8) & 0xFF);
			for (int y = top; y < top + rows; y++) {
				bmp.getPixels(row, 0, width, 0, y, width, 1);
				for (int xb = 0; xb < widthBytes; xb++) {
					int b = 0;
					for (int bit = 0; bit < 8; bit++) {
						int x = xb * 8 + bit;
						if (x < width && isInk(row[x])) {
							b |= 0x80 >> bit;
						}
					}
					out.write(b);
				}
			}
		}

		out.write(0x1B); out.write(0x64); out.write(4); // ESC d 4  feed past the tear bar
		return out.toByteArray();
	}

	private static int lastInkRow(Bitmap bmp) {
		int width = bmp.getWidth();
		int[] row = new int[width];
		for (int y = bmp.getHeight() - 1; y > 0; y--) {
			bmp.getPixels(row, 0, width, 0, y, width, 1);
			for (int px : row) {
				if (isInk(px)) {
					return Math.min(bmp.getHeight() - 1, y + 8);
				}
			}
		}
		return 0;
	}

	private static boolean isInk(int argb) {
		int a = (argb >>> 24) & 0xFF;
		if (a < 128) {
			return false;
		}
		int r = (argb >> 16) & 0xFF;
		int g = (argb >> 8) & 0xFF;
		int b = argb & 0xFF;
		return (r * 299 + g * 587 + b * 114) / 1000 < BLACK_BELOW_LUMA;
	}

	private static void sleep(long ms) {
		try {
			Thread.sleep(ms);
		} catch (InterruptedException e) {
			Thread.currentThread().interrupt();
		}
	}
}
