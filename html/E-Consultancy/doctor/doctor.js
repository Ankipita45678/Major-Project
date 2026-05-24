import { getDoc } from "https://www.gstatic.com/firebasejs/9.22.2/firebase-firestore.js";
import { db } from "../common/firebase.js";
import {
  collection,
  doc,
  updateDoc,
  onSnapshot,
  addDoc
} from "https://www.gstatic.com/firebasejs/9.22.2/firebase-firestore.js";

let localStream = null;
let remoteStream = new MediaStream();
let peerConnection = null;

const servers = {
  iceServers: [
    { urls: "stun:stun.l.google.com:19302" }
  ]
};

// DOM Elements
const statusText = document.getElementById("status");
const localVideo = document.getElementById("localVideo");
const remoteVideo = document.getElementById("remoteVideo");
const hangUpButton = document.getElementById("hangUp");
const toggleAudioButton = document.getElementById("toggleAudio");
const toggleVideoButton = document.getElementById("toggleVideo");

hangUpButton.style.display = "none"; // Initially hidden

// Get callId from URL
const urlParams = new URLSearchParams(window.location.search);
const callId = urlParams.get("callId");

if (!callId) {
  alert("No call ID provided.");
  throw new Error("Missing callId in URL");
}

// Initialize media and call
async function start() {
  await initMedia();
  await acceptRequest(callId);
}

// Initialize local media
async function initMedia() {
  localStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
  localVideo.srcObject = localStream;
}

// Accept request and set up WebRTC
async function acceptRequest(callId) {
  statusText.textContent = "Status: Connecting to patient...";
  const callDoc = doc(db, "calls", callId);
  const offerCandidates = collection(callDoc, "offerCandidates");
  const answerCandidates = collection(callDoc, "answerCandidates");

  peerConnection = new RTCPeerConnection(servers);
  localStream.getTracks().forEach(track => peerConnection.addTrack(track, localStream));

  peerConnection.onicecandidate = event => {
    if (event.candidate) {
      addDoc(answerCandidates, event.candidate.toJSON());
    }
  };

  peerConnection.ontrack = event => {
    event.streams[0].getTracks().forEach(track => remoteStream.addTrack(track));
  };
  remoteVideo.srcObject = remoteStream;

  // const callData = (await getDoc(callDoc)).data();
  // const offerDescription = callData.offer;
  // await peerConnection.setRemoteDescription(new RTCSessionDescription(offerDescription));
  onSnapshot(callDoc, async (snapshot) => {
    const data = snapshot.data();
    if (!peerConnection.currentRemoteDescription && data?.offer) {
      const offerDescription = new RTCSessionDescription(data.offer);
      await peerConnection.setRemoteDescription(offerDescription);
  
      const answerDescription = await peerConnection.createAnswer();
      await peerConnection.setLocalDescription(answerDescription);
  
      await updateDoc(callDoc, {
        answer: {
          type: answerDescription.type,
          sdp: answerDescription.sdp
        },
        status: "connected"
      });
    }
  });
  
  const answerDescription = await peerConnection.createAnswer();
  await peerConnection.setLocalDescription(answerDescription);

  await updateDoc(callDoc, {
    answer: {
      type: answerDescription.type,
      sdp: answerDescription.sdp
    },
    status: "connected"
  });

  // Listen for ICE candidates from patient
  onSnapshot(offerCandidates, snapshot => {
    snapshot.docChanges().forEach(change => {
      if (change.type === "added") {
        const candidate = new RTCIceCandidate(change.doc.data());
        peerConnection.addIceCandidate(candidate);
      }
    });
  });

  // Handle connection status
  peerConnection.onconnectionstatechange = () => {
    if (peerConnection.connectionState === "connected") {
      statusText.textContent = "Status: Connected to patient";
      hangUpButton.style.display = "inline-block";
    } else if (["disconnected", "closed", "failed"].includes(peerConnection.connectionState)) {
      cleanup();
    }
  };
}

// Cleanup on hang up or disconnect
function cleanup() {
  if (peerConnection) {
    peerConnection.close();
    peerConnection = null;
  }
  if (localStream) {
    localStream.getTracks().forEach(track => track.stop());
    localStream = null;
  }
  if (remoteStream) {
    remoteStream.getTracks().forEach(track => remoteStream.removeTrack(track));
    remoteStream = new MediaStream();
    remoteVideo.srcObject = null;
  }
  hangUpButton.style.display = "none";
  statusText.textContent = "Status: Call ended";
  setTimeout(() => window.location.reload(), 1000);
}

// Hang up event
hangUpButton.addEventListener("click", () => {
  cleanup();
  alert("Call ended.");
});

// Mute/Unmute Audio
let isAudio = true;
toggleAudioButton.addEventListener("click", () => {
  isAudio = !isAudio;
  localStream.getAudioTracks().forEach(track => track.enabled = isAudio);
  toggleAudioButton.innerHTML = isAudio ? '<span class="material-icons">volume_off</span> Mute' : '<span class="material-icons">volume_up</span> Unmute';
});

// Toggle Camera
let isVideo = true;
toggleVideoButton.addEventListener("click", () => {
  isVideo = !isVideo;
  localStream.getVideoTracks().forEach(track => track.enabled = isVideo);
  toggleVideoButton.innerHTML = isVideo ? '<span class="material-icons">videocam</span> Turn Off Camera' : '<span class="material-icons">videocam_off</span> Turn On Camera';
});

// Start everything
start();
