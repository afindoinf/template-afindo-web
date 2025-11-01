
//button state
//$('button').isLoading()
$.fn.isLoading = function(loading = true) {
    this.prop('disabled', loading)
        .html(loading ? 'Loading...' : 'Submit');
    return this;
};