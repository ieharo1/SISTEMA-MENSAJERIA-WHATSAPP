from pynput.keyboard import Key, Controller
import time
message = "El vaper va a hacer todo pilas "
keyboard= Controller()

time.sleep(5)
for num in range (300):
    for letter in message:
        keyboard .press(letter)
        keyboard.release(letter)
    keyboard.press(Key.enter)
    keyboard.release(Key.enter)
