<h1>New contact request</h1>
<p><strong>Name:</strong> {{ $submission->name }}</p>
<p><strong>Email:</strong> <a href="mailto:{{ $submission->email }}">{{ $submission->email }}</a></p>
<p><strong>Phone:</strong> {{ $submission->phone ?: '—' }}</p>
<p><strong>Company:</strong> {{ $submission->company ?: '—' }}</p>
<p><strong>Language:</strong> {{ strtoupper($submission->locale) }}</p>
<p><strong>Subject:</strong> {{ $submission->subject }}</p>
<hr>
<p style="white-space:pre-wrap">{{ $submission->message }}</p>
<p><small>Submission ID: {{ $submission->id }} · {{ $submission->created_at }}</small></p>
