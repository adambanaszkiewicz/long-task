# Overall idea

I put the feature into separate Module, and shared code into Shared directory.
Module has 4 layers, layers are closed:
- UserInterface accepts the request from users (the API).
- Application consists of use cases and queue messages - orchestration of processing
- Domain stores framework-agnostic entities and business rules
- Infrastructure is a port&adapter implementation to external world

The idea of the solution is:
1. Accept the file using API endpoint, validate it and push its filepath to Use Case
2. ProcessFile Use Case is responsible for file storage and triggering
   the background processing with async consumer using ProcessFileMessage.
3. ProcessFileHandler is executed to process the message from queue. It just accepts
   the message, and executes separate ProcessFile usecase passing the message
   arguments to it. (Use Cases are plain processing units, Message Handler is just
   a bridge between Use Case and framework's Messenger).
4. ProcessFile use case responsibility is to fetch file, process is using
   Domain Service (I assume that this processing is a business process
   with some constraints, rules etc, not just technical conversion between formats),
   and save the filepath to result file back into database along with changing
   the file status.


# Files uploading

This is just naive implementation of file uploading, because I don't know:
- How big files our infra can accept
- What is the priority of the processing (performance, size of the data)
- What to do with the processed files (store them forever, or only for some short period of time)
- How many files we assume to get from clients daily (1 per day, 1000s per day)

In some cases we should consider to upload big files (or big amount of files)
into S3 directly, instead of accepting those in this application,
and just use reference to this uploaded file in S3.

I would implement https://flysystem.thephpleague.com/docs/ to handle
different filesystems, for local development, tests and production.
I decided to just write it down in here as a comment, because it is just a
decision based on factors which I miss.

This is also reason why I skipped some of the validation. There should be stronger
one for uploaded file to be sure we are dealing with real documents that we expect.


# Result file

I don't know if file download is also part of the task as it is not specified directly.
For that I would create two separate endpoints - one for download the file, and
second to fetch the status of the processing. But here is a catch. Depends of factors
the last endpoint could be overwhelmed and maybe better idea is to just implement
a separate microservice for that, using Go or Rust language (those are very fast).
Alternative solution would be WebSockets - instead of asking the backend about the status,
we just can allow backend to inform clients when the processing is done. But this
may require more work than just Go/Rust microservice and other factors must be taken
into consideration.


# Race Condition

I'm aware that this solution (async message processing) can suffer with Race Condition.
I would need to spend more time to discover if this problem is real and how to fix it.
I assume that awareness of it is just enough in this case :)
