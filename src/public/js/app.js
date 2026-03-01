// public/js/app.js - Global mode with CDN

console.log('app.js loaded successfully!');

const pusher = new Pusher('laravel_key', {
    wsHost: 'localhost',
    wsPort: 8080,
    forceTLS: false,
    enabledTransports: ['ws'],  // add 'wss' later if https
    disableStats: true,
    cluster: 'ru',
    // No 'cluster' – Reverb is self-hosted, omit it!
});
// window.Echo = new window.Echo({
//     broadcaster: 'reverb',  // This tells Echo to use Reverb/custom protocol
//     key: 'laravel_key',
//     wsHost: 'localhost',
//     wsPort: 8080,
//     forceTLS: false,
//     enabledTransports: ['ws'],
//     disableStats: true
// });

console.log('Echo initialized with key:', 'laravel_key');
pusher.connection.bind('connected', function() {
    console.log('Reverb WebSocket connected successfully!');
    document.getElementById('status').innerHTML += '<div class="success">Reverb connected!</div>';
});

pusher.connection.bind('error', function(err) {
    console.error('Reverb connection error:', err);
    document.getElementById('status').innerHTML += '<div class="error">Reverb error: ' + (err.message || 'Unknown') + '</div>';
});

// Subscribe to channel and bind event
const channel = pusher.subscribe('job-status');
channel.bind('App\\Events\\JobProcessedEvent', function(data) {
    console.log('JobProcessedEvent received:', data);
    document.getElementById('status').innerHTML =
        '<div class="success">Job processed with data: ' + (data.data || JSON.stringify(data)) + '</div>';
});


// Your file upload handler (prevent reload)
const uploadForm = document.getElementById('uploadForm');
if (uploadForm) {
    uploadForm.addEventListener('submit', function(e) {
        e.preventDefault();
        console.log('Upload form submitted');

        const formData = new FormData();
        formData.append('file', document.getElementById('file').files[0]);

        fetch('/upload', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            console.log('Upload success:', data);
            document.getElementById('status').innerHTML = '<div class="success">' + (data.message || 'File uploaded!') + '</div>';
        })
        .catch(error => {
            console.error('Upload error:', error);
            document.getElementById('status').innerHTML = '<div class="error">Upload failed</div>';
        });
    });
}

// Process job button (POST without body)
const processBtn = document.getElementById('processJobBtn');
if (processBtn) {
    processBtn.addEventListener('click', function() {
        console.log('Process job button clicked');
        fetch('/process-job', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            console.log('Job dispatched:', data);
            document.getElementById('status').innerHTML = '<div class="info">Job dispatched to queue. Waiting...</div>';
        })
        .catch(error => {
            console.error('Dispatch error:', error);
            document.getElementById('status').innerHTML = '<div class="error">Error dispatching job</div>';
        });
    });
}
