<form id="chatSizeForm">
    <input type="hidden" name="mode" value="size"><input type="hidden" name="product_id" value="{{ data_get($product,'id') }}">
    <div class="chat-form-group"><label for="chat-size-foot-length">Chiều dài chân của bạn (cm)</label><input id="chat-size-foot-length" type="number" name="foot_length_cm" step="0.1" required></div>
    <button class="btn chat-send" type="submit" @disabled(!($enabled ?? false))>Hỏi size phù hợp</button>
</form>
